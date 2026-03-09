<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">System Settings</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- System Configuration Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">System Configuration</h6>
                <span class="badge bg-primary text-white">Core</span>
            </div>
            <div class="card-body">
                <div class="alert alert-info border-left-info" role="alert">
                    <i class="fas fa-info-circle mr-2"></i>
                    Hapa unaona mipangilio mikuu ya mfumo. Kwa sasa, mipangilio hii imewekwa kwenye faili la <code>config.php</code> kwa ajili ya usalama.
                </div>
                
                <form>
                     <div class="form-group mb-4">
                        <label class="small mb-1 font-weight-bold text-gray-700">Jina la Mfumo (Site Name)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-globe text-gray-600"></i></span>
                            <input type="text" class="form-control bg-light border-0 small" value="<?php echo SITENAME; ?>" readonly>
                        </div>
                        <small class="form-text text-muted mt-2">Jina hili linaonekana kwenye login na header.</small>
                    </div>
                    
                    <div class="form-group mb-4">
                        <label class="small mb-1 font-weight-bold text-gray-700">Sarafu (Currency)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-money-bill text-gray-600"></i></span>
                            <input type="text" class="form-control bg-light border-0 small" value="TZS (Tanzanian Shilling)" readonly>
                        </div>
                        <small class="form-text text-muted mt-2">Sarafu inayotumika kwenye miamala yote.</small>
                    </div>

                    <div class="form-group">
                        <label class="small mb-1 font-weight-bold text-gray-700">URL ya Mfumo</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-link text-gray-600"></i></span>
                            <input type="text" class="form-control bg-light border-0 small" value="<?php echo URLROOT; ?>" readonly>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- System Info Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Taarifa za Mfumo</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="small text-gray-500 text-uppercase mb-1">Toleo (Version)</div>
                    <div class="h6 mb-0 font-weight-bold text-gray-800">1.0.0</div>
                </div>
                <hr>
                <div class="mb-3">
                    <div class="small text-gray-500 text-uppercase mb-1">PHP Version</div>
                    <div class="h6 mb-0 font-weight-bold text-gray-800"><?php echo phpversion(); ?></div>
                </div>
                <hr>
                <div class="mb-0">
                    <div class="small text-gray-500 text-uppercase mb-1">Mawasiliano ya Msaada</div>
                    <div class="font-weight-bold text-primary">admin@example.com</div>
                    <div class="small text-gray-600">+255 123 456 789</div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4 border-left-warning">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">Kidokezo cha Usalama</h6>
            </div>
            <div class="card-body">
                <p class="mb-0 text-gray-600 small">
                    Baadhi ya mipangilio imefungwa (read-only) ili kuzuia mabadiliko yasiyotarajiwa ambayo yanaweza kuvuruga mfumo. Ikiwa unahitaji kubadilisha jina la mfumo au database, wasiliana na msanidi programu.
                </p>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/layouts/footer.php'; ?>