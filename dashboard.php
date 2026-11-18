<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0 mt-3">
            <div class="card-body p-4">
                <h3>Selamat Datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h3>
                <p class="text-muted mb-0">
                    Anda login sebagai: <strong><?= htmlspecialchars($_SESSION['role']) ?></strong>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3 g-3">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <i class="bi bi-box-seam fs-1 text-primary"></i>
                <h5>Data Produk</h5>
                <p class="text-muted">Pengelolaan data produk.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <i class="bi bi-people fs-1 text-success"></i>
                <h5>Data Pelanggan</h5>
                <p class="text-muted">Pengelolaan data pelanggan.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <i class="bi bi-receipt fs-1 text-warning"></i>
                <h5>Faktur & Kuitansi</h5>
                <p class="text-muted">Informasi faktur dan kuitansi.</p>
            </div>
        </div>
    </div>
</div>