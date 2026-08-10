<?php
ob_start(); // Turns on output buffering
$pagetitle = "Verify Account";
require_once('assets/header.php');
require_once('assets/db_connect.php');

$err = $msg = '';

if (isset($_GET['email'])) {
    $email = $_GET['email'];
    // echo $email;
} else {
    echo "No email found";
}

if (isset($_GET['code'])) {
    $code = $_GET['code'];
    // echo $code;
} else {
    $code = "";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $code = $_POST['code'];

    $query = "SELECT * FROM users WHERE email = ? AND verification_code  = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $email, $code);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows !== 1) {
        $err = "Verification failed";
    } else {
        $record = $result->fetch_assoc();
        $query = "UPDATE users SET verification_code = NULL, account_verification = CURRENT_TIMESTAMP()  WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $record['id']);
        $stmt->execute();
        $msg = 'Verification Successful';
        header("Location: login.php");
    }
}

?>

<div class="relative flex min-h-screen flex-col justify-center overflow-hidden bg-slate-50 py-12 sm:py-24">
    <div class="relative bg-white px-6 pt-10 pb-9 shadow-xl mx-auto w-full max-w-md rounded-2xl">
        <div class="mx-auto flex w-full max-w-md flex-col space-y-8">

            <!-- Header -->
            <div class="flex flex-col items-center justify-center text-center space-y-2">
                <div class="font-semibold text-3xl text-slate-900">
                    <p>Email Verification</p>
                </div>
                <div class="flex flex-row text-sm font-medium text-slate-400">
                    <p>We have sent a code to your email <span class="text-slate-800 font-semibold"><?= $email ?></span>
                    </p>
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
                        <div class="flex flex-row items-center justify-between mx-auto w-full max-w-xs gap-3">
                            <div class="w-full h-16">
                                <input inputmode="numeric" pattern="[0-9]*"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="w-full h-full flex flex-col items-center justify-center text-center px-5 outline-none rounded-xl border border-slate-200 text-lg bg-white focus:bg-slate-50 focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600 transition-all font-semibold"
                                    type="text" name="code" id="" maxlength="6" value="<?= $code ?>">
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col space-y-5">
                            <div>
                                <button type="submit"
                                    class="flex flex-row items-center justify-center text-center w-full border rounded-xl outline-none py-5 bg-indigo-600 border-none text-white text-sm font-semibold shadow-sm hover:bg-indigo-700 transition-colors">
                                    Verify Account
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