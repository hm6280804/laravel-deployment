<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css'])
</head>
<body>
    <body class="bg-gray-100 min-h-screen flex flex-col items-center py-10">

  <h1 class="text-4xl font-extrabold text-gray-900 mb-6 tracking-wide">
    This is Home Page for Client
  </h1>

  <a href="{{ route('bioData') }}" 
     class="mb-8 inline-block bg-blue-600 text-white font-semibold px-6 py-3 rounded-full shadow-md hover:bg-blue-700 transition duration-300">
    + Add
  </a>

  <div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4 text-center text-gray-800 underline decoration-blue-500">
      User Details
    </h2>
    @if (session('success'))
        <div style="color: green; margin-top: 10px;">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-300 rounded-lg shadow-md bg-white">
        <thead class="bg-blue-600 text-white">
          <tr>
            <th class="py-3 px-6 text-left">ID</th>
            <th class="py-3 px-6 text-left">First Name</th>
            <th class="py-3 px-6 text-left">Last Name</th>
            <th class="py-3 px-6 text-left">Age</th>
            <th class="py-3 px-6 text-left">Photo</th>
            <th class="py-3 px-6 text-left">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          @if (!empty($userInfo))
              @foreach ($userInfo as $info)
                <tr class="hover:bg-gray-100">
                  <td class="py-3 px-6">{{$info->id}}</td>
                  <td class="py-3 px-6">{{$info->first_name}}</td>
                  <td class="py-3 px-6">{{$info->last_name}}</td>
                  <td class="py-3 px-6">{{$info->age}}</td>
      
                  <td class="py-3 px-6">
                    @if ($info->photo)
                        <img src="{{ asset('storage/' . $info->photo) }}" 
                          alt="User Photo" 
                          class="w-12 h-12 rounded-lg object-contain border">
                    @else
                        <span class="text-gray-500 italic">No Image</span>
                    @endif
                  </td>

                



                  <td class="py-3 px-6 flex space-x-2">
                    <a href="{{ route('editInfo', $info->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-1 px-3 rounded-lg transition duration-300 cursr-pointer">
                      Edit
                    </a>
                    <form action="{{ route('deleteUserInfo', $info->id) }}" method="post" onsubmit="return confirm('Are you sure yow want to Delete?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="bg-red-500 hover:bg-red-600  text-white font-semibold py-1 px-3 rounded-lg transition duration-300 cursor-pointer">
                        Delete
                      </button>
                    </form>
                  </td>
                </tr>
              @endforeach
          @endif
        </tbody>
      </table>
    </div>
  </div>

</body>

</body>
</html>