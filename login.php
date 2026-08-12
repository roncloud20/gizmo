<?php
ob_start(); // Turns on output buffering
$pagetitle = "Verify Account";
require_once('assets/header.php');
require_once('assets/db_connect.php');

$err = $msg = $email = $password = "";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = "SELECT * FROM users WHERE email = ? AND account_verification IS NOT NULL";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows !== 1) {
        $err = "Login Failed";
    } else {
        $record = $result->fetch_assoc();
        if(password_verify($password, $record['password'])) {
            $msg = "Login Successfully";
            // session_start();
            $_SESSION['id'] = $record['id'];
            $_SESSION['firstname'] = $record['firstname'];
            $_SESSION['lastname'] = $record['lastname'];
            $_SESSION['email'] = $record['email'];
            header('Location: dashboard.php');
        } else {
            $err = "Login Failed";
        }
    }
}

?>

<div class="relative flex min-h-screen flex-col justify-center overflow-hidden bg-slate-50 py-12 sm:py-24">
    <div class="relative bg-white px-6 pt-10 pb-9 shadow-xl mx-auto w-full max-w-md rounded-2xl">
        <div class="mx-auto flex w-full max-w-md flex-col space-y-5">

            <!-- Header -->
            <div class="flex flex-col items-center justify-center text-center space-y-2">
                <div class="font-semibold text-3xl text-slate-900">
                    <p>Account Login</p>
                </div>
            </div>

            <div>
                <h3 class="text-2xl text-center font-bold text-red-500"><?= $err ?></h3>
                <h3 class="text-2xl text-center font-bold text-green-500"><?= $msg ?></h3>
            </div>

            <!-- Form -->
            <div>
                <form action="" method="post">
                    <div class="flex flex-col space-y-16">

                        <!-- OTP Input Grid -->
                        <div class="flex flex-col items-center justify-between mx-auto w-full max-w-xs gap-3">
                            <div class="w-full h-16">
                                <input
                                    class="w-full h-full flex flex-col items-center justify-center px-5 outline-none rounded-xl border border-slate-200 text-medium bg-white focus:bg-slate-50 focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600 transition-all font-regular"
                                    type="email" name="email" id="" placeholder="E-Mail Address" value="<?= $email ?>">
                            </div>
                            <div class="w-full h-16">
                                <input
                                    class="w-full h-full flex flex-col items-center justify-center px-5 outline-none rounded-xl border border-slate-200 text-medium bg-white focus:bg-slate-50 focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600 transition-all font-regular"
                                    type="password" name="password" id="" placeholder="Password" value="<?= $password ?>">
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col space-y-5">
                            <div>
                                <button type="submit"
                                    class="flex flex-row items-center justify-center text-center w-full border rounded-xl outline-none py-5 bg-indigo-600 border-none text-white text-sm font-semibold shadow-sm hover:bg-indigo-700 transition-colors">
                                    Login Account
                                </button>
                            </div>

                            <!-- Footer Links -->
                            <div
                                class="flex flex-row items-center justify-center text-center text-sm font-medium space-x-1 text-slate-500">
                                <p>Didn't receive the code?</p>
                                <a class="flex flex-row items-center text-indigo-600 hover:underline" href="#resend"
                                    target="_blank" rel="noopener noreferrer">
                                    Resend code
                                </a>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

        </div>
    </div>
</div>