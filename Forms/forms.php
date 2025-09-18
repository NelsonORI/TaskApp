<?php
class forms {
    private function submit_button($value){
        // Use Bootstrap button classes
        echo "<input type='submit' class='btn btn-primary' value='{$value}'>";
    }

    public function signup(){
        ?>
        <div class="container mt-5">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title text-center">Signup Form</h2>
                    <form action='../mail.php' method='post'>
                        <div class="mb-3">
                            <label for='username' class="form-label">Username:</label>
                            <input type='text' id='username' name='username' class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for='email' class="form-label">Email:</label>
                            <input type='email' id='email' name='email' class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for='password' class="form-label">Password:</label>
                            <input type='password' id='password' name='password' class="form-control" required>
                        </div>
                        <?php $this->submit_button('Sign Up'); ?>
                        <a href="login.php" class="ms-3">Already have an account? Log in</a>
                    </form>
                </div>
            </div>
        </div>
        <?php
    }

    public function login(){
        ?>
        <div class="container mt-5">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title text-center">Login Form</h2>
                    <form action='../submit_login.php' method='post'>
                        <div class="mb-3">
                            <label for='username' class="form-label">Username:</label>
                            <input type='text' id='username' name='username' class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for='password' class="form-label">Password:</label>
                            <input type='password' id='password' name='password' class="form-control" required>
                        </div>
                        <?php $this->submit_button('Log In'); ?>
                        <a href="index.php" class="ms-3">Don't have an account? Sign up</a>
                    </form>
                </div>
            </div>
        </div>
        <?php
    }
}
?>