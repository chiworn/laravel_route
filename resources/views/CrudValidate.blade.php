<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
     <form action="{{url('/store')}}" method="POST">
        @csrf
        <label>Name:</label>
        <input type="text" name="name"><br><br>

        <label>Gender:</label>
        <select name="gender">
            <option value="">--Select--</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select><br><br>

        <button type="submit">Save</button>
    </form>
<table border="1" cellpadding="5">
       <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>Action</th>
    </tr>
      @foreach($users as $user1)
            <tr>
                <td>{{$user1->id}}</td>
                <td>{{$user1->Name}}</td>
                <td>{{$user1->gender}}</td>
                  <td>
                    <form action="{{route('delete',$user1->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                         <a href="{{url('find/'.$user1->id)}}">Edit</a>
                        <button type="submit">delete</button>
                    </form>
                   
                  </td>
            </tr>
        @endforeach

  
</body>
</html>