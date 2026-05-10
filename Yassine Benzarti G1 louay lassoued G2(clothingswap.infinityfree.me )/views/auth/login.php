<?php
// Interface de connexion
require_once 'views/layouts/main.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center">
                <h4>Login</h4>
            </div>
            <div class="card-body">
                <form action="index.php?page=auth&action=doLogin" 
                      method="POST">

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" 
                               name="email" 
                               class="form-control" 
                               required>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" 
                               name="password" 
                               class="form-control" 
                               required>
                    </div>

                    <!-- Submit -->
                    <button type="submit" 
                            class="btn btn-dark w-100">
                        Login
                    </button>
                </form>

                <!-- Register link -->
                <div class="text-center mt-3">
                    <a href="index.php?page=auth&action=register">
                        Don't have an account? Register
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'views/layouts/footer.php'; ?>