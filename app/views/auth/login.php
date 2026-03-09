<?php require APPROOT . '/views/layouts/header.php'; ?>

<style>
    .bg-login-image {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        background-size: cover;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
    }
    .login-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-branding {
        padding: 2rem;
        text-align: center;
    }
    .login-branding i {
        opacity: 0.8;
    }
    .feature-list {
        text-align: left;
        display: inline-block;
        margin-top: 1.5rem;
        font-size: 0.9rem;
        opacity: 0.9;
    }
</style>

<div class="container login-container">
    <div class="card o-hidden border-0 shadow-lg my-5 w-100" style="max-width: 900px;">
        <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
                <div class="col-lg-6 d-none d-lg-block bg-login-image">
                    <div class="login-branding">
                        <i class="fas fa-hand-holding-usd fa-5x mb-4"></i>
                        <h2 class="h4 font-weight-bold mb-3"><?php echo defined('SITENAME') ? SITENAME : 'Loan System'; ?></h2>
                        <p class="mb-4">Karibu kwenye mfumo bora wa usimamizi wa mikopo.</p>
                        
                        <div class="feature-list">
                            <div class="mb-2"><i class="fas fa-check-circle me-2"></i> Usimamizi wa Wakopaji</div>
                            <div class="mb-2"><i class="fas fa-check-circle me-2"></i> Ripoti za Kina</div>
                            <div class="mb-2"><i class="fas fa-check-circle me-2"></i> Usalama wa Taarifa</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4"><?php echo Lang::get('login_title'); ?></h1>
                            <p class="mb-4 text-muted"><?php echo Lang::get('login_subtitle'); ?></p>
                        </div>
                        
                        <?php Session::flash('register_success'); ?>
                        <?php Session::flash('login_fail'); // Assuming you might add this ?>
                        
                        <form class="user" action="<?php echo URLROOT; ?>/auth/login" method="post">
                            <?php echo CSRF::input(); ?>
                            <div class="form-group mb-3">
                                <label class="small mb-1 font-weight-bold"><?php echo Lang::get('email_label'); ?></label>
                                <input type="email" name="email" class="form-control form-control-user <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>"
                                    id="exampleInputEmail" aria-describedby="emailHelp"
                                    placeholder="<?php echo Lang::get('email_label'); ?>..." value="<?php echo $data['email']; ?>">
                                <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
                            </div>
                            <div class="form-group mb-3">
                                <label class="small mb-1 font-weight-bold"><?php echo Lang::get('password_label'); ?></label>
                                <input type="password" name="password" class="form-control form-control-user <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>"
                                    id="exampleInputPassword" placeholder="<?php echo Lang::get('password_label'); ?>" value="<?php echo $data['password']; ?>">
                                <span class="invalid-feedback"><?php echo $data['password_err']; ?></span>
                            </div>
                            <!-- 
                            <div class="form-group">
                                <div class="custom-control custom-checkbox small">
                                    <input type="checkbox" class="custom-control-input" id="customCheck">
                                    <label class="custom-control-label" for="customCheck">Remember Me</label>
                                </div>
                            </div> 
                            -->
                            <button type="submit" class="btn btn-primary btn-user btn-block w-100 font-weight-bold py-2 mt-4">
                                <?php echo Lang::get('login_btn'); ?>
                            </button>
                        </form>
                        <hr>
                        <div class="text-center">
                            <a class="small" href="#">Forgot Password?</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
