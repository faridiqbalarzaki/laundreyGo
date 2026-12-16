<?php
/**
 * Dashboard Admin - Perbaikan Tampilan Card
 */
?>
<div style="margin-top: auto; display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
    <div class="dash-action-stat" style="cursor: default;" title="Informasi cucian siap diambil">
        <span style="font-size: 0.72rem; color: #475569; font-weight: 500;">Belum kabari WA</span>
        <span class="num-tabular" style="font-size: 0.92rem; font-weight: 600; color: #0369A1;"><?= (int)$unnotifiedWa ?> nota</span>
    </div>
    <div class="dash-action-stat is-danger" style="cursor: default;" title="Informasi pesanan belum lunas">
        <span style="font-size: 0.72rem; color: #475569; font-weight: 500;">Belum lunas (<?= (int)$unpaidCount ?>)</span>
        <span class="num-tabular" style="font-size: 0.92rem; font-weight: 600; color: #B91C1C;"><?= \App\Core\Helper::rupiah($unpaidTotal) ?></span>
    </div>
</div>
