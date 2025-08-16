<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </style>
  <title>Crud App</title>
</head>
<body>
  <div class="container">
    
  <div class="flex justify-between my-5">

      <h1 class="text-red-500 text-xl mx-5">Home</h1>
      <a href="/create" class="bg-green-600 text-white rounded py-2 px-4">Add New Post</a>
  </div>
@if (session('success'))
    <div class="bg-green-500 text-bold  p-4 rounded mx-5">
        {{ session('success') }}
    </div>
@endif



<div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    Id
                </th>
                <th scope="col" class="px-6 py-3">
                    Name
                </th>
                <th scope="col" class="px-6 py-3">
                    Description
                </th>
                <th scope="col" class="px-6 py-3">
                    Image
                </th>
                <th scope="col" class="px-6 py-3">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
          @foreach ($posts as $post)
               <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$post->id}}
                </th>
                <td class="px-6 py-4">
                    {{$post->name}}
                </td>
                <td class="px-6 py-4">
                   {{$post->description}}
                </td>
                <td class="px-6 py-4">
                   <img src="images/{{$post->image}}" width="80px" alt="">
                </td>
                <td class="px-6 py-4">
                    <a href="#" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Edit</a>
                </td>
            </tr>
          @endforeach
            
           
        </tbody>
    </table>
</div>

</body>
</html>