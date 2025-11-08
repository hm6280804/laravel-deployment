<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simple Form</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #74ebd5, #ACB6E5);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      width: 320px;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      color: #555;
      font-weight: 600;
    }

    input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      transition: 0.3s;
    }

    input:focus {
      border-color: #6c63ff;
      outline: none;
      box-shadow: 0 0 5px rgba(108, 99, 255, 0.3);
    }

    button {
      width: 100%;
      padding: 10px;
      background: #6c63ff;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover {
      background: #574bff;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Enter Your Details</h2>
    <form method="post" action="{{ route('storeUser') }}" enctype="multipart/form-data">
    @csrf
      <div class="form-group">
        <label for="fname">First Name</label>
        <input type="text" value="{{ old('first_name') }}" name="first_name" id="fname" placeholder="Enter first name" >
        @error('first_name')
            <div class="text-danger" style="color: red; font-size: 14px;">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label for="lname">Last Name</label>
        <input type="text" value="{{ old('last_name') }}" name="last_name" id="lname" placeholder="Enter last name" >
        @error('last_name')
            <div class="text-danger" style="color: red; font-size: 14px;">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label for="age">Age</label>
        <input type="number" value="{{ old('age') }}" name="age" id="age" placeholder="Enter age">
        @error('age')
            <div class="text-danger" style="color: red; font-size: 14px;">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label for="photo">Upload Photo</label>
        <input type="file" class="w-full border border-gray-300 rounded-md p-2 focus:ring focus:ring-blue-300" name="photo" id="photo">
        @error('photo')
            <div class="text-danger" style="color: red; font-size: 14px;">{{ $message }}</div>
        @enderror
      </div>

      <button type="submit">Submit</button>
      @if (session('success'))
        <div style="color: green; margin-top: 10px;">{{ session('success') }}</div>
      @endif
    </form>
  </div>

</body>
</html>
