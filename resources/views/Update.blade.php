<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    @if(isset($user))
    <form action="{{route('update',$user->id)}}" method="POST">
        @csrf
         @method('put')
        <label>Name:</label>
        <input type="text" name="name" value="{{$user->Name}}"><br><br>

        <label>Gender:</label>
        <select name="gender">
    
            <option value="Male" {{ isset($user) && $user->gender == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ isset($user) && $user->gender == 'Female' ? 'selected' : '' }}>Female</option>
        </select><br><br>
        <button type="submit">Update</button>
    </form>
    @endif
    
</body>
</html>