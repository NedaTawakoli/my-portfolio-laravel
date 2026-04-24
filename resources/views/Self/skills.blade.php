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
                <h1 class="ml-2">Skills</h1>
            </div>
                    <div class="mt-4 relative flex w-full gap-4">
                        <h1 class="border-t-4 mt-4 w-[44%]"></h1>
                        <h1 class="text-3xl font-bold text-gray-400 text-center ">My Skills</h1>
                        <h1 class="border-t-4 mt-4 w-[44%]"></h1>
                    </div>
         <h1 class="text-center text-3xl text-gray-400 my-3">Here are some of the things I'm good at.</h1>
         <div class="w-full flex gap-4 my-3">
         <div class="w-[30%] text-gray-400 text-center text-3xl flex shadow-xl flex-col">
            <img class="" src="image/a3.jpg" alt="">
            <h1>HTML</h1>
            <div class="w-full  flex">
                 <div class="bg-gray-100 w-full rounded-xl flex h-[3vh] mt-4 mx-9">
                            <h2 class="border w-[80%] rounded-xl p-2 bg-gray-200"></h2>
                        </div>
                        <h2 class="text-4xl">90%</h2>
         </div>
         <h1>I can create the structure of websites using HTML.</h1>
         <h1>⭐⭐⭐⭐⭐</h1>
         </div>
         </div>
</div>
</body>
</html>
