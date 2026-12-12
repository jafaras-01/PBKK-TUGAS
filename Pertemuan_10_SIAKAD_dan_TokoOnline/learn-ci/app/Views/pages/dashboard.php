<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2 class="fw-bold mb-1">Dashboard Akademik</h2>
<p class="text-muted mb-4">Sistem Informasi Akademik (SIAKAD) - PBKK-C</p>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3">
            <small class="text-muted text-uppercase">Total Mahasiswa</small>
            <h3 class="fw-bold mt-1"><?= esc($total_mahasiswa) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3">
            <small class="text-muted text-uppercase">Total User</small>
            <h3 class="fw-bold mt-1"><?= esc($total_user) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3">
            <small class="text-muted text-uppercase">Dosen Aktif</small>
            <h3 class="fw-bold mt-1"><?= esc($dosen_aktif) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3">
            <small class="text-muted text-uppercase">Mata Kuliah</small>
            <h3 class="fw-bold mt-1"><?= esc($mata_kuliah) ?></h3>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
