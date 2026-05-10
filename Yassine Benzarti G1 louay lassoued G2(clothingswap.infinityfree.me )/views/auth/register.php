<?php
// Interface d'inscription
require_once 'views/layouts/main.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center">
                <h4>Register</h4>
            </div>
            <div class="card-body">
                <form action="index.php?page=auth&action=doRegister" 
                      method="POST">

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" 
                               name="name" 
                               class="form-control" 
                               required>
                    </div>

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

                    <!-- Address -->
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" 
                               name="address" 
                               class="form-control">
                    </div>

                    <!-- Submit -->
                    <button type="submit" 
                            class="btn btn-dark w-100">
                        Register
                    </button>
                </form>

                <!-- Login link -->
                <div class="text-center mt-3">
                    <a href="index.php?page=auth&action=login">
                        Already have an account? Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'views/layouts/footer.php'; ?>