<?php
ob_start(); // Turns on output buffering
$pagetitle = "Register";
require_once('assets/header.php');
require_once('assets/db_connect.php');
require_once("assets/mailer.php");

// initialize variables to store form data
$msg = $firstname = $lastname = $email = $password = $confirm_password = $tel = $dob = "";
$fnerr = $lnerr = $emerr = $passerr = $cpasserr = $telerr = $doberr = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = htmlspecialchars($_POST['firstname']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $confirm_password = htmlspecialchars($_POST['confirm-password']);
    $tel = htmlspecialchars($_POST['tel']);
    $dob = htmlspecialchars($_POST['dob']);
    $avatar = $_FILES['avatar'] ?? null;

    // Firstname validation
    if (empty($firstname)) {
        $fnerr = "Firstname is required";
    }

    // Lastname validation
    if (empty($lastname)) {
        $lnerr = "Lastname is required";
    }

    // Email validation 
    if (empty($email)) {
        $emerr = "E-Mail is required";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emerr = "Invalid email format";
    } else {
        $query = "SELECT * FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $emerr = "Email already exists";
        }
    }

    // Password validation
    if (empty($password)) {
        $passerr = "Password is required";
    } else if ($password !== $confirm_password) {
        $passerr = $cpasserr = "Passwords do not match";
    } else if (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/", $password)) {
        $passerr = "Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character";
    } else {
        $password = password_hash($password, PASSWORD_DEFAULT);
    }

    // Confirm Password validation
    if (empty($confirm_password)) {
        $cpasserr = "Confirm Password is required";
    }

    // Telephone validation
    if (empty($tel)) {
        $telerr = "Telephone is required";
    } else if (!preg_match("/^(\+234|0)[789][01]\d{8}$/", $tel)) {
        $telerr = "Invalid number format";
    } else {
        $query = "SELECT * FROM users WHERE tel = ?";
        $stmt = mysqli_prepare($conn, $query);
        $stmt->bind_param("s", $tel);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $telerr = "Telephone number already exists";
        }
    }


    if (isset($avatar) && $avatar['error'] == 0) {
        $fullname = $firstname . "_" . $lastname;
        $filename = uniqid("$fullname") . '.' . pathinfo($avatar['name'], PATHINFO_EXTENSION);
        $filelocation = "profilepictures/" . $filename;
    } else {
        $filelocation = null; // Default avatar
    }

    // // Database Population
    if ($fnerr == "" && $lnerr == "" && $emerr == "" && $passerr == "" && $cpasserr == "" && $telerr == "" && $doberr == "") {
        $code = rand(100000, 999999);
        $fullname = $firstname . " " . $lastname;
        $link = "http://localhost/gizmo/verify.php?email=$email&code=$code";
        $query = "INSERT INTO users(firstname, lastname, email, password, tel, dob, profile_picture, verification_code) VALUES (?,?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        $stmt->bind_param("ssssssss", $firstname, $lastname, $email, $password, $tel, $dob, $filelocation, $code);
        $mail->addAddress($email, $fullname);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Account Verification';
        $mail->Body = "<h1>Hello $fullname</h1> <p>Thank you for registering on our platform Gizmo Store</p> <p>here is your verification code: $code </p> <p> Or click this link to verify <a href='$link'>Verify Here</a>";

        $mail->send();
        if ($stmt->execute()) {
            if (isset($filelocation)) {
                move_uploaded_file($avatar['tmp_name'], $filelocation);
            }

            $msg = "<h1 class='text-green-500'>Registration successful!</h1>";
            header("Location: http://localhost/gizmo/verify.php?email=$email");
        } else {
            $msg = "<h1 class='text-red-500'>Registration failed.</h1>";
        }
    } else {
        $msg = "<h1 class='text-red-500'>Registration failed.</h1>";
    }
}
?>
<main class="bg-white md:h-screen dark:bg-neutral-900">
    <div class="grid md:grid-cols-2 items-center w-full h-full">
        <div class="max-md:order-1 p-4">
            <img src="https://readymadeui.com/signin-image.webp"
                class="lg:max-w-3/4 w-full h-full aspect-square object-contain block mx-auto" alt="login-image" />
        </div>

        <div class="flex items-center px-8 py-12 bg-[#0C172C] w-full h-full lg:p-12 dark:bg-neutral-800">
            <div class="max-w-md mx-auto w-full">
                <div class="text-3xl font-bold text-center"><?= $msg ?></div>


                <div class="mb-10">
                    <h1 class="text-2xl font-bold text-slate-50">Create an account</h1>
                </div>



                <form class="space-y-6 w-full flex-row flex-wrap" method="post" enctype="multipart/form-data">
                    <!-- Image Upload -->
                    <div class="flex flex-col items-center justify-center">
                        <img src="https://readymadeui.com/team-1.webp" class="w-30 h-30 rounded-md" alt="avatar-5"
                            id="preview" />
                        <label for="uploadFile"
                            class="flex items-center w-max gap-2 py-2 px-3.5 text-sm rounded-md font-semibold cursor-pointer tracking-wide text-white border border-blue-600 bg-blue-600 hover:bg-blue-700 transition-all  focus-within:ring-2 focus-within:ring-blue-500 mx-auto mt-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-4 fill-white inline" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path
                                    d="M15.241 8 13.26 6.018v8.732a1.25 1.25 0 1 1-2.5 0V6.018L8.777 8a1.25 1.25 0 1 1-1.768-1.768l4.116-4.116a1.25 1.25 0 0 1 1.768 0l4.116 4.116A1.25 1.25 0 0 1 15.24 8z"
                                    data-original="#000000" />
                                <path
                                    d="M20.009 14c-.69 0-1.25.56-1.25 1.25v3.5h-13.5v-3.5a1.25 1.25 0 1 0-2.5 0V19a2.25 2.25 0 0 0 2.25 2.25h14a2.25 2.25 0 0 0 2.25-2.25v-3.75c0-.69-.56-1.25-1.25-1.25"
                                    data-original="#000000" />
                            </svg>
                            Upload
                            <input type="file" id="uploadFile" class="sr-only" accept="image/jpeg, image/png, image/jpg"
                                name="avatar" />
                        </label>
                    </div>

                    <!-- Firstname -->
                    <div>
                        <label for="firstname" class="mb-2 text-slate-50 font-medium text-sm inline-block">First
                            Name</label>
                        <input type="text" id="firstname" name="firstname" placeholder="John"
                            class="px-3 py-2.5 text-sm text-slate-50 rounded-md bg-gray-800 w-full outline-1 -outline-offset-1 outline-gray-700 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 dark:bg-neutral-700 dark:outline-neutral-600"
                            value="<?= $firstname ?>" />
                        <span class="text-red-500"><?= $fnerr ?></span>
                    </div>

                    <!-- Lastname -->
                    <div>
                        <label for="lastname" class="mb-2 text-slate-50 font-medium text-sm inline-block">Last
                            Name</label>
                        <input type="text" id="lastname" name="lastname" placeholder="Doe"
                            class="px-3 py-2.5 text-sm text-slate-50 rounded-md bg-gray-800 w-full outline-1 -outline-offset-1 outline-gray-700 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 dark:bg-neutral-700 dark:outline-neutral-600"
                            value="<?= $lastname ?>" />
                        <span class="text-red-500"><?= $lnerr ?></span>
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="mb-2 text-slate-50 font-medium text-sm inline-block">Email</label>
                        <input type="email" id="email" name="email" placeholder="john@readymadeui.com"
                            class="px-3 py-2.5 text-sm text-slate-50 rounded-md bg-gray-800 w-full outline-1 -outline-offset-1 outline-gray-700 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 dark:bg-neutral-700 dark:outline-neutral-600"
                            value="<?= $email ?>" />
                        <span class="text-red-500"><?= $emerr ?></span>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password"
                            class="mb-2 text-slate-50 font-medium text-sm inline-block">Password</label>
                        <input type="password" id="password" name="password" placeholder="••••••••"
                            class="px-3 py-2.5 text-sm text-slate-50 rounded-md bg-gray-800 w-full outline-1 -outline-offset-1 outline-gray-700 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 dark:bg-neutral-700 dark:outline-neutral-600"
                            value="<?= $password ?>" />
                        <span class="text-red-500"><?= $passerr ?></span>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="confirm-password"
                            class="mb-2 text-slate-50 font-medium text-sm inline-block">Confirm
                            password</label>
                        <input type="password" id="confirm-password" name="confirm-password" placeholder="••••••••"
                            class="px-3 py-2.5 text-sm text-slate-50 rounded-md bg-gray-800 w-full outline-1 -outline-offset-1 outline-gray-700 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 dark:bg-neutral-700 dark:outline-neutral-600"
                            value="<?= $confirm_password ?>" />
                        <span class="text-red-500"><?= $cpasserr ?></span>
                    </div>

                    <!-- Tel -->
                    <div>
                        <label for="tel" class="mb-2 text-slate-50 font-medium text-sm inline-block">Telephone</label>
                        <input type="tel" id="tel" name="tel" placeholder="+234-(0)800-000-0000"
                            class="px-3 py-2.5 text-sm text-slate-50 rounded-md bg-gray-800 w-full outline-1 -outline-offset-1 outline-gray-700 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 dark:bg-neutral-700 dark:outline-neutral-600"
                            value="<?= $tel ?>" />
                        <span class="text-red-500"><?= $telerr ?></span>
                    </div>

                    <!-- Date Of Birth -->
                    <div>
                        <label for="dob" class="mb-2 text-slate-50 font-medium text-sm inline-block">Date of
                            Birth</label>
                        <input type="date" id="dob" name="dob"
                            class="px-3 py-2.5 text-sm text-slate-50 rounded-md bg-gray-800 w-full outline-1 -outline-offset-1 outline-gray-700 focus:outline-2 focus:-outline-offset-2 focus:outline-blue-600 dark:bg-neutral-700 dark:outline-neutral-600"
                            value="<?= $dob ?>" />
                        <span class="text-red-500"><?= $doberr ?></span>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="flex items-start flex-wrap gap-2">
                        <label class="flex items-center group has-[input:checked]:text-slate-900">
                            <input id="tmc" name="tmc" type="checkbox" required class="sr-only" />
                            <!-- Custom box -->
                            <span
                                class="flex h-4 w-4 shrink-0 items-center justify-center rounded outline-1 outline-gray-700 bg-gray-800 dark:bg-neutral-700 dark:outline-neutral-600 group-has-[input:checked]:bg-blue-600 group-has-[input:checked]:outline-blue-600 group-focus-within:outline-2 group-focus-within:outline-blue-600"
                                aria-hidden="true">
                                <!-- Checkmark -->
                                <svg class="size-3 text-white opacity-0 group-has-[input:checked]:opacity-100"
                                    viewBox="0 0 12 10" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 5l3 3 7-7" />
                                </svg>
                            </span>
                            <span class="ml-3 text-sm text-slate-300">
                                I accept the
                            </span>
                        </label>

                        <a href="#"
                            class="ml-1 text-sm font-medium text-blue-500 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
                            Terms and Conditions
                        </a>
                    </div>

                    <button type="submit"
                        class="w-full py-2 px-3.5 text-sm rounded-md font-semibold cursor-pointer tracking-wide text-white border border-blue-600 bg-blue-600 hover:bg-blue-700 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                        Create an account</button>
                </form>

                <div class="mt-6 text-slate-50 text-sm text-center">Already have an account? <a href="#"
                        class="text-blue-500 hover:underline ml-1 font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
                        Login here</a>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const uploadFile = document.getElementById('uploadFile');
    const preview = document.getElementById('preview');

    uploadFile.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>