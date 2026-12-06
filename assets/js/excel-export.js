/**
 * LaundryGo Aqua — Native Excel (.xlsx) Workbook Generator
 * Zero-dependency client-side OOXML (.xlsx) + ZIP (STORE + IEEE CRC-32) builder.
 * Menghasilkan file Excel asli yang langsung rapi saat dibuka di Microsoft Excel,
 * LibreOffice Calc, maupun Google Sheets (auto-width, header biru LaundryGo,
 * border, zebra row, nomor HP aman sebagai teks, format Rupiah numerik, & rumus SUM).
 */
(function (root) {
  'use strict';

  const encoder = new TextEncoder();

  // --- 1. IEEE 802.3 CRC-32 & MINIMAL ZIP BUILDER (STORE METHOD 0) ---
  const CRC_TABLE = new Uint32Array(256);
  for (let i = 0; i < 256; i++) {
    let c = i;
    for (let k = 0; k < 8; k++) {
      c = (c & 1) ? (0xEDB88320 ^ (c >>> 1)) : (c >>> 1);
    }
    CRC_TABLE[i] = c >>> 0;
  }

  function crc32(bytes) {
    let c = 0xFFFFFFFF;
    for (let i = 0; i < bytes.length; i++) {
      c = CRC_TABLE[(c ^ bytes[i]) & 0xFF] ^ (c >>> 8);
    }
    return (c ^ 0xFFFFFFFF) >>> 0;
  }

  function getDosDateTime(now) {
    const d = now || new Date();
    const year = Math.max(1980, d.getFullYear());
    const dosTime = ((d.getHours() & 0x1F) << 11) | ((d.getMinutes() & 0x3F) << 5) | ((d.getSeconds() >> 1) & 0x1F);
    const dosDate = (((year - 1980) & 0x7F) << 9) | (((d.getMonth() + 1) & 0x0F) << 5) | (d.getDate() & 0x1F);
    return { dosTime, dosDate };
  }

  function buildZip(entries) {
    const { dosTime, dosDate } = getDosDateTime(new Date());
    const localParts = [];
    const centralParts = [];
    let offset = 0;

    for (const entry of entries) {
      const nameBytes = encoder.encode(entry.name);
      const dataBytes = (entry.data instanceof Uint8Array) ? entry.data : encoder.encode(String(entry.data));
      const checksum = crc32(dataBytes);
      const size = dataBytes.length;

      // Local file header (30 bytes + filename)
      const localHeader = new Uint8Array(30 + nameBytes.length);
      const lv = new DataView(localHeader.buffer);
      lv.setUint32(0, 0x04034B50, true); // signature
      lv.setUint16(4, 20, true);         // version needed 2.0
      lv.setUint16(6, 0x0800, true);     // UTF-8 filename flag
      lv.setUint16(8, 0, true);          // method 0 = STORE
      lv.setUint16(10, dosTime, true);
      lv.setUint16(12, dosDate, true);
      lv.setUint32(14, checksum, true);
      lv.setUint32(18, size, true);
      lv.setUint32(22, size, true);
      lv.setUint16(26, nameBytes.length, true);
      lv.setUint16(28, 0, true);         // extra len
      localHeader.set(nameBytes, 30);

      localParts.push(localHeader, dataBytes);

      // Central directory header (46 bytes + filename)
      const cdHeader = new Uint8Array(46 + nameBytes.length);
      const cv = new DataView(cdHeader.buffer);
      cv.setUint32(0, 0x02014B50, true); // signature
      cv.setUint16(4, 20, true);         // version made by
      cv.setUint16(6, 20, true);         // version needed
      cv.setUint16(8, 0x0800, true);     // UTF-8 flag
      cv.setUint16(10, 0, true);         // method STORE
      cv.setUint16(12, dosTime, true);
      cv.setUint16(14, dosDate, true);
      cv.setUint32(16, checksum, true);
      cv.setUint32(20, size, true);
      cv.setUint32(24, size, true);
      cv.setUint16(28, nameBytes.length, true);
      cv.setUint16(30, 0, true);         // extra len
      cv.setUint16(32, 0, true);         // comment len
      cv.setUint16(34, 0, true);         // disk start
      cv.setUint16(36, 0, true);         // internal attrs
      cv.setUint32(38, 0, true);         // external attrs
      cv.setUint32(42, offset, true);    // local header offset
      cdHeader.set(nameBytes, 46);

      centralParts.push(cdHeader);
      offset += localHeader.length + dataBytes.length;
    }

    const cdOffset = offset;
    let cdSize = 0;
    for (const part of centralParts) cdSize += part.length;

    // End of Central Directory (22 bytes)
    const eocd = new Uint8Array(22);
    const ev = new DataView(eocd.buffer);
    ev.setUint32(0, 0x06054B50, true);
    ev.setUint16(4, 0, true);
    ev.setUint16(6, 0, true);
    ev.setUint16(8, entries.length, true);
    ev.setUint16(10, entries.length, true);
    ev.setUint32(12, cdSize, true);
    ev.setUint32(16, cdOffset, true);
    ev.setUint16(20, 0, true);

    const totalLen = offset + cdSize + eocd.length;
    const out = new Uint8Array(totalLen);
    let pos = 0;
    for (const part of localParts) { out.set(part, pos); pos += part.length; }
    for (const part of centralParts) { out.set(part, pos); pos += part.length; }
    out.set(eocd, pos);
    return out;
  }

  // --- 2. XML & CELL HELPERS ---
  function xmlEsc(str) {
    return String(str ?? '')
      .replace(/[\x00-\x08\x0B\x0C\x0E-\x1F]/g, '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&apos;');
  }

  function colLetter(colIdx1) {
    let n = colIdx1;
    let s = '';
    while (n > 0) {
      const rem = (n - 1) % 26;
      s = String.fromCharCode(65 + rem) + s;
      n = Math.floor((n - 1) / 26);
    }
    return s;
  }

  function sanitizeSheetName(raw, fallbackIdx) {
    let name = String(raw || `Sheet${fallbackIdx}`).replace(/[\\\/\?\*\[\]:]/g, ' ').trim();
    if (!name) name = `Sheet${fallbackIdx}`;
    return name.slice(0, 31);
  }

  // Style indices mapped directly to xl/styles.xml cellXfs
  const ST = {
    DEFAULT: 0,
    TITLE: 1,
    SUBTITLE: 2,
    HEAD_L: 3,
    HEAD_C: 4,
    HEAD_R: 5,
    TEXT: 6,
    TEXT_Z: 7,
    CENTER: 8,
    CENTER_Z: 9,
    CURRENCY: 10,
    CURRENCY_Z: 11,
    PERCENT: 12,
    PERCENT_Z: 13,
    TOTAL_L: 14,
    TOTAL_C: 15,
    TOTAL_CURR: 16,
    SECTION: 17,
    GOOD: 18,
    GOOD_Z: 19,
    WARN: 20,
    WARN_Z: 21,
    INT: 22,
    INT_Z: 23,
    TOTAL_PCT: 24
  };

  function buildStylesXml() {
    return `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <numFmts count="2">
    <numFmt numFmtId="164" formatCode="&quot;Rp &quot;#,##0;-&quot;Rp &quot;#,##0;&quot;Rp &quot;0"/>
    <numFmt numFmtId="165" formatCode="0&quot;%&quot;"/>
  </numFmts>
  <fonts count="8">
    <font><sz val="10"/><color rgb="FF0F172A"/><name val="Calibri"/></font>
    <font><b/><sz val="13"/><color rgb="FF0F172A"/><name val="Calibri"/></font>
    <font><sz val="9.5"/><color rgb="FF475569"/><name val="Calibri"/></font>
    <font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
    <font><b/><sz val="10"/><color rgb="FF0F172A"/><name val="Calibri"/></font>
    <font><b/><sz val="10"/><color rgb="FF0369A1"/><name val="Calibri"/></font>
    <font><b/><sz val="10"/><color rgb="FF166534"/><name val="Calibri"/></font>
    <font><b/><sz val="10"/><color rgb="FFB91C1C"/><name val="Calibri"/></font>
  </fonts>
  <fills count="6">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF0369A1"/><bgColor indexed="64"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/><bgColor indexed="64"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFE0F2FE"/><bgColor indexed="64"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/><bgColor indexed="64"/></patternFill></fill>
  </fills>
  <borders count="4">
    <border><left/><right/><top/><bottom/><diagonal/></border>
    <border>
      <left style="thin"><color rgb="FFCBD5E1"/></left>
      <right style="thin"><color rgb="FFCBD5E1"/></right>
      <top style="thin"><color rgb="FFCBD5E1"/></top>
      <bottom style="thin"><color rgb="FFCBD5E1"/></bottom>
      <diagonal/>
    </border>
    <border>
      <left style="thin"><color rgb="FF075985"/></left>
      <right style="thin"><color rgb="FF075985"/></right>
      <top style="thin"><color rgb="FF075985"/></top>
      <bottom style="thin"><color rgb="FF075985"/></bottom>
      <diagonal/>
    </border>
    <border>
      <left style="thin"><color rgb="FFCBD5E1"/></left>
      <right style="thin"><color rgb="FFCBD5E1"/></right>
      <top style="medium"><color rgb="FF0369A1"/></top>
      <bottom style="double"><color rgb="FF0369A1"/></bottom>
      <diagonal/>
    </border>
  </borders>
  <cellStyleXfs count="1">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>
  </cellStyleXfs>
  <cellXfs count="25">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>
    <xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>
    <xf numFmtId="0" fontId="3" fillId="2" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>
    <xf numFmtId="0" fontId="3" fillId="2" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>
    <xf numFmtId="0" fontId="3" fillId="2" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center" wrapText="1"/></xf>
    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>
    <xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>
    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>
    <xf numFmtId="164" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>
    <xf numFmtId="165" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>
    <xf numFmtId="165" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>
    <xf numFmtId="0" fontId="4" fillId="4" borderId="3" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>
    <xf numFmtId="0" fontId="4" fillId="4" borderId="3" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="164" fontId="5" fillId="4" borderId="3" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>
    <xf numFmtId="0" fontId="4" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>
    <xf numFmtId="0" fontId="6" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="6" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="7" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="7" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="3" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>
    <xf numFmtId="3" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>
    <xf numFmtId="165" fontId="4" fillId="4" borderId="3" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>
  </cellXfs>
  <cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>
</styleSheet>`;
  }

  function estimateDisplayLen(cell) {
    if (cell == null) return 0;
    if (typeof cell === 'object') {
      if (cell.type === 'currency') {
        const num = Number(cell.displayValue ?? cell.value ?? 0);
        return (`Rp ${Math.round(Math.abs(num)).toLocaleString('id-ID')}`).length + 2;
      }
      if (cell.type === 'percent') return String(cell.value ?? 0).length + 2;
      if (cell.formula) {
        const num = Number(cell.displayValue ?? 0);
        return cell.type === 'currency'
          ? (`Rp ${Math.round(Math.abs(num)).toLocaleString('id-ID')}`).length + 3
          : 12;
      }
      return String(cell.value ?? '').length;
    }
    return String(cell).length;
  }

  function renderCellXml(ref, cell, defaultStyle, isZebra) {
    if (cell == null) {
      return `<c r="${ref}" s="${defaultStyle}"/>`;
    }

    // Object cell with type/formula/align/tone
    if (typeof cell === 'object' && !Array.isArray(cell)) {
      const type = cell.type || 'string';
      let styleId = cell.style;

      if (styleId == null) {
        if (cell.isTotal) {
          if (type === 'currency') styleId = ST.TOTAL_CURR;
          else if (type === 'percent') styleId = ST.TOTAL_PCT;
          else if (cell.align === 'center') styleId = ST.TOTAL_C;
          else styleId = ST.TOTAL_L;
        } else if (cell.tone === 'good') {
          styleId = isZebra ? ST.GOOD_Z : ST.GOOD;
        } else if (cell.tone === 'warn') {
          styleId = isZebra ? ST.WARN_Z : ST.WARN;
        } else if (type === 'currency') {
          styleId = isZebra ? ST.CURRENCY_Z : ST.CURRENCY;
        } else if (type === 'percent') {
          styleId = isZebra ? ST.PERCENT_Z : ST.PERCENT;
        } else if (type === 'number' || type === 'int') {
          styleId = isZebra ? ST.INT_Z : ST.INT;
        } else if (cell.align === 'center') {
          styleId = isZebra ? ST.CENTER_Z : ST.CENTER;
        } else {
          styleId = defaultStyle;
        }
      }

      if (cell.formula) {
        const cached = (cell.displayValue !== undefined && Number.isFinite(Number(cell.displayValue)))
          ? `<v>${Number(cell.displayValue)}</v>`
          : '';
        return `<c r="${ref}" s="${styleId}"><f>${xmlEsc(cell.formula)}</f>${cached}</c>`;
      }

      if (type === 'currency' || type === 'number' || type === 'int' || type === 'percent') {
        const numVal = Number(cell.value ?? 0);
        const safeNum = Number.isFinite(numVal) ? numVal : 0;
        return `<c r="${ref}" s="${styleId}"><v>${safeNum}</v></c>`;
      }

      return `<c r="${ref}" t="inlineStr" s="${styleId}"><is><t xml:space="preserve">${xmlEsc(cell.value ?? '')}</t></is></c>`;
    }

    // Primitive fallback (stored strictly as string unless explicit number)
    if (typeof cell === 'number' && Number.isFinite(cell)) {
      return `<c r="${ref}" s="${isZebra ? ST.INT_Z : ST.INT}"><v>${cell}</v></c>`;
    }
    return `<c r="${ref}" t="inlineStr" s="${defaultStyle}"><is><t xml:space="preserve">${xmlEsc(cell)}</t></is></c>`;
  }

  /**
   * Membangun XML worksheet lengkap dari objek konfigurasi:
   * {
   *   name: 'Daftar Pesanan',
   *   title: 'DAFTAR PESANAN — ADI LAUNDRY KARANGPLOSO',
   *   subtitle: 'Diekspor pada ...',
   *   freezeHeader: true,
   *   autoFilter: true,
   *   blocks: [
   *     {
   *       sectionTitle: '...', // opsional (untuk laporan multi-tabel)
   *       columns: [{ header: 'No', width: 6, align: 'center', type: 'int' }, ...],
   *       rows: [[...], ...],
   *       totalRow: [...] // opsional, mendukung { formula: 'SUM(...)', type: 'currency', displayValue: 123000, isTotal: true }
   *     }
   *   ]
   * }
   */
  function buildWorksheetXml(sheetCfg) {
    const blocks = sheetCfg.blocks || [];
    let maxCols = 1;
    for (const blk of blocks) {
      if (blk.columns && blk.columns.length > maxCols) maxCols = blk.columns.length;
    }

    const colWidths = new Array(maxCols).fill(10);
    const rowsXml = [];
    const merges = [];
    let rowIdx = 1;
    let freezeRow = 0;
    let autoFilterRef = '';

    // 1. Title & Subtitle block
    if (sheetCfg.title) {
      const lastCol = colLetter(maxCols);
      rowsXml.push(`<row r="${rowIdx}" ht="26" customHeight="1"><c r="A${rowIdx}" t="inlineStr" s="${ST.TITLE}"><is><t>${xmlEsc(sheetCfg.title)}</t></is></c></row>`);
      if (maxCols > 1) merges.push(`A${rowIdx}:${lastCol}${rowIdx}`);
      rowIdx++;
    }
    if (sheetCfg.subtitle) {
      const lastCol = colLetter(maxCols);
      rowsXml.push(`<row r="${rowIdx}" ht="18" customHeight="1"><c r="A${rowIdx}" t="inlineStr" s="${ST.SUBTITLE}"><is><t>${xmlEsc(sheetCfg.subtitle)}</t></is></c></row>`);
      if (maxCols > 1) merges.push(`A${rowIdx}:${lastCol}${rowIdx}`);
      rowIdx++;
    }
    if (sheetCfg.title || sheetCfg.subtitle) {
      rowsXml.push(`<row r="${rowIdx}" ht="8" customHeight="1"/>`);
      rowIdx++;
    }

    // 2. Table Blocks
    blocks.forEach((blk, blkIdx) => {
      if (blkIdx > 0) {
        rowsXml.push(`<row r="${rowIdx}" ht="12" customHeight="1"/>`);
        rowIdx++;
      }

      const cols = blk.columns || [];
      const blkColCount = Math.max(1, cols.length);

      if (blk.sectionTitle) {
        const lastBlkCol = colLetter(blkColCount);
        let cells = '';
        for (let c = 1; c <= blkColCount; c++) {
          const ref = `${colLetter(c)}${rowIdx}`;
          if (c === 1) {
            cells += `<c r="${ref}" t="inlineStr" s="${ST.SECTION}"><is><t>${xmlEsc(blk.sectionTitle)}</t></is></c>`;
          } else {
            cells += `<c r="${ref}" s="${ST.SECTION}"/>`;
          }
        }
        rowsXml.push(`<row r="${rowIdx}" ht="22" customHeight="1">${cells}</row>`);
        if (blkColCount > 1) merges.push(`A${rowIdx}:${lastBlkCol}${rowIdx}`);
        rowIdx++;
      }

      // Header row
      const headerRowIdx = rowIdx;
      let headCells = '';
      cols.forEach((col, ci) => {
        const ref = `${colLetter(ci + 1)}${rowIdx}`;
        const align = col.headerAlign || col.align || (col.type === 'currency' || col.type === 'number' || col.type === 'percent' ? 'right' : 'left');
        const hStyle = align === 'center' ? ST.HEAD_C : (align === 'right' ? ST.HEAD_R : ST.HEAD_L);
        headCells += `<c r="${ref}" t="inlineStr" s="${hStyle}"><is><t>${xmlEsc(col.header || '')}</t></is></c>`;
        const hLen = String(col.header || '').length + 4;
        const minW = col.minWidth || col.width || 10;
        colWidths[ci] = Math.max(colWidths[ci], minW, hLen);
      });
      rowsXml.push(`<row r="${rowIdx}" ht="24" customHeight="1">${headCells}</row>`);
      if (blkIdx === 0 && sheetCfg.freezeHeader) {
        freezeRow = rowIdx;
      }
      rowIdx++;

      // Data rows
      const dataStartRow = rowIdx;
      const dataRows = blk.rows || [];
      dataRows.forEach((rData, ri) => {
        const isZebra = (ri % 2 === 1);
        let rowCells = '';
        for (let ci = 0; ci < cols.length; ci++) {
          const col = cols[ci] || {};
          const ref = `${colLetter(ci + 1)}${rowIdx}`;
          let val = rData[ci];
          if (val !== null && val !== undefined && typeof val !== 'object') {
            val = {
              value: val,
              type: col.type || 'string',
              align: col.align || 'left'
            };
          } else if (val && typeof val === 'object') {
            val = Object.assign({ type: col.type || 'string', align: col.align || 'left' }, val);
          }
          const defStyle = col.align === 'center' ? (isZebra ? ST.CENTER_Z : ST.CENTER) : (isZebra ? ST.TEXT_Z : ST.TEXT);
          rowCells += renderCellXml(ref, val, defStyle, isZebra);

          const est = estimateDisplayLen(val) + 3;
          const cap = col.maxWidth || 42;
          colWidths[ci] = Math.max(colWidths[ci], Math.min(cap, est));
        }
        rowsXml.push(`<row r="${rowIdx}" ht="20" customHeight="1">${rowCells}</row>`);
        rowIdx++;
      });
      const dataEndRow = rowIdx - 1;

      if (blkIdx === 0 && sheetCfg.autoFilter && dataRows.length > 0) {
        autoFilterRef = `A${headerRowIdx}:${colLetter(cols.length)}${dataEndRow}`;
      }

      // Total row (auto-resolves { sumCol: true } into real Excel SUM formula!)
      if (blk.totalRow && Array.isArray(blk.totalRow)) {
        let totCells = '';
        for (let ci = 0; ci < cols.length; ci++) {
          const col = cols[ci] || {};
          const ref = `${colLetter(ci + 1)}${rowIdx}`;
          let cell = blk.totalRow[ci];
          if (cell && typeof cell === 'object' && cell.sumCol) {
            const letter = colLetter(ci + 1);
            const formula = dataRows.length > 0 ? `SUM(${letter}${dataStartRow}:${letter}${dataEndRow})` : '0';
            cell = Object.assign({}, cell, { formula, isTotal: true, type: cell.type || col.type || 'currency' });
          } else if (cell !== null && cell !== undefined && typeof cell !== 'object') {
            cell = { value: cell, type: 'string', align: col.align || 'left', isTotal: true };
          } else if (cell && typeof cell === 'object') {
            cell = Object.assign({ isTotal: true, align: col.align || 'left' }, cell);
          } else {
            cell = { value: '', type: 'string', isTotal: true };
          }
          totCells += renderCellXml(ref, cell, ST.TOTAL_L, false);
          const est = estimateDisplayLen(cell) + 3;
          colWidths[ci] = Math.max(colWidths[ci], Math.min(col.maxWidth || 42, est));
        }
        rowsXml.push(`<row r="${rowIdx}" ht="23" customHeight="1">${totCells}</row>`);
        rowIdx++;
      }
    });

    const colsXml = colWidths.map((w, idx) => {
      const cleanW = Math.max(8, Math.min(46, Math.round(w * 10) / 10));
      return `<col min="${idx + 1}" max="${idx + 1}" width="${cleanW}" customWidth="1"/>`;
    }).join('');

    const sheetViewXml = freezeRow > 0
      ? `<sheetViews><sheetView tabSelected="1" workbookViewId="0"><pane ySplit="${freezeRow}" topLeftCell="A${freezeRow + 1}" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>`
      : `<sheetViews><sheetView workbookViewId="0"/></sheetViews>`;

    const autoFilterXml = autoFilterRef ? `<autoFilter ref="${autoFilterRef}"/>` : '';
    const mergeXml = merges.length > 0
      ? `<mergeCells count="${merges.length}">${merges.map(m => `<mergeCell ref="${m}"/>`).join('')}</mergeCells>`
      : '';

    return `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <sheetPr><pageSetUpPr fitToPage="1"/></sheetPr>
  ${sheetViewXml}
  <sheetFormatPr defaultRowHeight="20"/>
  <cols>${colsXml}</cols>
  <sheetData>${rowsXml.join('')}</sheetData>
  ${autoFilterXml}
  ${mergeXml}
  <pageMargins left="0.5" right="0.5" top="0.6" bottom="0.6" header="0.3" footer="0.3"/>
  <pageSetup orientation="landscape" fitToWidth="1" fitToHeight="0"/>
</worksheet>`;
  }

  function buildWorkbookBytes(sheets) {
    const safeSheets = (sheets || []).map((s, idx) => Object.assign({}, s, {
      name: sanitizeSheetName(s.name, idx + 1)
    }));
    if (safeSheets.length === 0) {
      throw new Error('Minimal satu worksheet diperlukan untuk ekspor Excel.');
    }

    const contentTypesOverrides = [
      `<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>`,
      `<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>`
    ];
    const workbookSheetsXml = [];
    const workbookRelsXml = [];
    const zipEntries = [];

    safeSheets.forEach((sh, idx) => {
      const sheetNum = idx + 1;
      const rId = `rId${sheetNum}`;
      contentTypesOverrides.push(
        `<Override PartName="/xl/worksheets/sheet${sheetNum}.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>`
      );
      workbookSheetsXml.push(
        `<sheet name="${xmlEsc(sh.name)}" sheetId="${sheetNum}" r:id="${rId}"/>`
      );
      workbookRelsXml.push(
        `<Relationship Id="${rId}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet${sheetNum}.xml"/>`
      );
      zipEntries.push({
        name: `xl/worksheets/sheet${sheetNum}.xml`,
        data: buildWorksheetXml(sh)
      });
    });

    const stylesRelId = `rId${safeSheets.length + 1}`;
    workbookRelsXml.push(
      `<Relationship Id="${stylesRelId}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>`
    );

    const contentTypesXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  ${contentTypesOverrides.join('\n  ')}
</Types>`;

    const rootRelsXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>`;

    const workbookXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>${workbookSheetsXml.join('')}</sheets>
</workbook>`;

    const workbookRelsDoc = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  ${workbookRelsXml.join('\n  ')}
</Relationships>`;

    zipEntries.unshift(
      { name: '[Content_Types].xml', data: contentTypesXml },
      { name: '_rels/.rels', data: rootRelsXml },
      { name: 'xl/workbook.xml', data: workbookXml },
      { name: 'xl/_rels/workbook.xml.rels', data: workbookRelsDoc },
      { name: 'xl/styles.xml', data: buildStylesXml() }
    );

    return buildZip(zipEntries);
  }

  function downloadWorkbook(filename, sheets) {
    const bytes = buildWorkbookBytes(sheets);
    const finalName = filename.endsWith('.xlsx') ? filename : `${filename}.xlsx`;
    const blob = new Blob([bytes], {
      type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
    });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = finalName;
    document.body.appendChild(link);
    link.click();
    setTimeout(() => {
      link.remove();
      URL.revokeObjectURL(url);
    }, 250);
    return true;
  }

  const api = {
    buildWorkbookBytes,
    downloadWorkbook,
    ST
  };

  if (typeof module !== 'undefined' && module.exports) {
    module.exports = api;
  }
  root.LaundryExcel = api;
})(typeof window !== 'undefined' ? window : globalThis);
