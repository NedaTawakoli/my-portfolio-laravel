<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
           @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="w-full flex flex-col gap-4">
     <div class="w-full flex  flex-col">
           <nav class="w-full flex  justify-between p-4 text-white font-bold text-2xl " style="background-image: linear-gradient(60deg,purple, black,purple,pink)">
                <h1><a href="Home">Home</a></h1>
                <h1><a href="About Me">About Me</a></h1>
                <h1><a href="Skills">Skills</a></h1>
                <h1><a href="Project">Project</a></h1>
                <h1><a href="Contact">Contact</a></h1>
            </nav>
            <div class="w-full py-3 text-gray-400  flex text-3xl bg-gray-100 gap-2">
                <h1 class="ml-2">Home</h1>
                <h1 class="ml-2">></h1>
                <h1 class="ml-2">About Me</h1>
            </div>
        <div class="mt-4 relative flex w-full gap-4">
        <h1 class="border-t-4 mt-4 w-[44%]"></h1>
        <h1 class="text-3xl font-bold text-gray-400 text-center ">My Skills</h1>
        <h1 class="border-t-4 mt-4 w-[44%]"></h1>
    </div>
    <div class="w-full flex ">
        <div class="w-full flex justify-between px-3">
                    <div class="w-[30%] text-gray-400 gap-4 flex bg-gray-50 flex-col mt-6 shadow-xl rounded-xl text-center text-xl p-4">
                    <h1 class=" text-center  py-4 text-3xl font-bold border-b">About Me</h1>
                    <h2>I'm 18 years old and a budding web designer who </h2> <h2>
                        loves technology and creativity.
                        </h2>
                 </div>
                    <div class="w-[30%] text-gray-400 gap-4 flex flex-col mt-6 shadow-xl rounded-xl text-center bg-gray-50 text-xl p-4">
                    <h1 class=" text-center py-4 text-3xl font-bold border-b">My Hobbies</h1>
                    <h1>I enjoy coding , reading</h1> and hiking in nature
                 </div>
                    <div class="w-[30%] gap-4 flex bg-gray-50 flex-col mt-6 shadow-xl text-gray-400 rounded-xl text-center text-xl p-4">
                    <h1 class=" text-center py-4 text-3xl border-b font-bold">My Goals</h1>
                    <h2>I want to build amazing website</h2>
                    and share my experiences.
                 </div>
                </div>
    </div>
    </div>
</body>
</html>
