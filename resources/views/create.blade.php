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

      <h1 class="text-red-500 text-xl mx-5">Create</h1>
      <a href="/" class="bg-green-600 text-white rounded py-2 px-4">Back to Home</a>
  </div>
  <div class="container mx-5 ">
    <form method="POST" action="{{route('store')}}" enctype="multipart/form-data" >
      @csrf
  <div class="flex flex-col gap-5">
     <label for="name">Name</label>
     @error('name')
        <div class="text-red-500">{{ $message }}</div>
        @enderror
    <input type="text" name="name" value="{{old('name')}}" class="border p-2 rounded" placeholder="Name"/>
     <label for="name">Description</label>
     @error('description')
        <div class="text-red-500">{{ $message }}</div>
        @enderror
    <input type="text" name="description" value="{{old('description')}}" class="border p-2 rounded" placeholder="Description" >
     <label for="name">Select Image</label>
     @error('image')
        <div class="text-red-500">{{ $message }}</div>
        @enderror
    <input type="file" name="image"  class="border p-2 rounded">
    <input type="submit" value="Create Post" class="bg-blue-500 text-white rounded py-2 px-4">
  </div>
  

</form>
</body>
</html>