<?php
$pagetitle = "Gizmo Store";
require_once('assets/header.php');

// echo bin2hex(random_bytes(32));
echo rand(100000,999999);
?>
<!-- hero section -->
<!-- <section class="grid lg:grid-cols-2 justify-center items-start gap-x-12 gap-y-16">
    <div class="mt-12 h-full lg:content-center px-4 md:px-8 lg:mt-0">
        <div class="max-w-3xl mx-auto text-center lg:mx-0 lg:text-left">
            <p class="mb-2 font-medium text-blue-700 text-sm uppercase dark:text-blue-500"><span
                    class="rotate-90 inline-block mr-2">|</span> app that help your business grow</p>
            <h1 class="text-4xl text-slate-900 font-bold !leading-tight mb-6 md:text-5xl dark:text-slate-50">Simple
                Solutions for Complex Problems</h1>
            <p class="text-slate-600 text-lg leading-relaxed dark:text-slate-400">Our intuitive platform streamlines
                every aspect of your business operations.
                Effortlessly manage projects, track inventory, and automate workflows, Connect meaningfully with
                customers through.</p>

            <div class="mt-8 flex flex-wrap justify-center gap-4 lg:justify-start">
                <a href="#"
                    class="py-2.5 px-4 text-sm rounded-md font-semibold text-white border border-blue-600 bg-blue-600 hover:bg-blue-700 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                    Get Started Free
                </a>
                <a href="#"
                    class="py-2.5 px-4 text-slate-900 text-sm font-semibold rounded-md bg-white border border-slate-300 transition-colors hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 dark:bg-neutral-800 dark:border-neutral-700 dark:text-slate-50 dark:hover:bg-neutral-700">
                    Integrations
                </a>
            </div>
        </div>

        <div class="flex items-center flex-wrap max-lg:justify-center gap-4 mt-8">
            <div class="flex -space-x-2">
                <img class="w-10 h-10 rounded-full border-2 border-white" src="https://readymadeui.com/team-1.webp"
                    alt="team img-1" />
                <img class="w-10 h-10 rounded-full border-2 border-white" src="https://readymadeui.com/team-2.webp"
                    alt="team img-2" />
                <img class="w-10 h-10 rounded-full border-2 border-white" src="https://readymadeui.com/team-3.webp"
                    alt="team img-3" />
            </div>
            <div class="text-slate-600 text-base dark:text-slate-400">
                <span class="font-semibold">Over 10,000</span> Professionals trust us
            </div>
        </div>
    </div>

    <div class="relative max-h-[730px] lg:h-screen">
        <img src="https://readymadeui.com/images/real-estate-img.webp" alt="app-img"
            class="w-full h-full object-cover object-top lg:mt-[-70px]" />
    </div>
</section> -->
<h1>Welcome to Gizmo Store</h1>
<form action="" enctype="multipart/form-data" class="space-y-6 w-full flex-row flex-wrap" method="post">
    <!-- Image Upload -->
    <div class="flex flex-col items-center justify-center">
        <img src="https://readymadeui.com/team-1.webp" class="w-30 h-30 rounded-md" alt="avatar-5" id="preview"  />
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
            <input type="file" name="avatar" id="uploadFile" class="sr-only" accept="image/jpeg, image/png, image/jpg" />
        </label>
    </div>
    <button type="submit" class=" py-2 px-3.5 text-sm rounded-md font-semibold cursor-pointer tracking-wide text-white border border-blue-600 bg-blue-600 hover:bg-blue-700 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
        Create an account
    </button>
</form>

<?php
// echo uniqid("avatar_");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once('assets/mailer.php');
}
//     $mail->setFrom('info@6bytes.site', 'Gizmo');
//     $mail->addAddress('olugbengaraymond20@gmail.com', "Olu");
//     $mail->isHTML(true);
//     $mail->Subject = 'Testing';
//     $mail->Body = "<h1> Just Testing </h1>";
//     $mail->AltBody = "Just Testing";
//     if($mail->send()) {
//         echo "<h1>Mail Sent</h1>";
//     } else {
//         echo "<h1>Mail Failed to send</h1>";
//     }
//     $avatar = $_FILES['avatar'] ?? null;
//     if($avatar['error'] == 0) {
//         $filename = uniqid("avatar_") . '.' . pathinfo($avatar['name'], PATHINFO_EXTENSION);
//         $filelocation = "profilepictures/" . $filename;
//         move_uploaded_file($avatar['tmp_name'], $filelocation);
//         echo '<pre>';
//         print_r($avatar);
//         echo '</pre>';
//         echo $filename;
//     }
// }
?>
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