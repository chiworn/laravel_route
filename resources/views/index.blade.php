<!DOCTYPE html>
<html>
<head>
  <title>Product CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- jQuery (must come before your script that uses it) -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

</head>
<body class="p-4">

<div class="container">
 
  <h2 class="mb-4">Product CRUD (Bootstrap Modals)</h2>

  <!-- Success message -->
  <div class="alert alert-success d-none" id="successMessage">Success message here</div>

  <!-- Add Button -->
  <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
    Add Product
  </button>
     @if(session('message'))
  <div class="alert alert-success">
      {{ session('message') }}
  </div>
@endif

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th><th>Name</th><th>Price</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
        @foreach($products as $pro)
      <tr>
        <td>{{$pro->id}}</td>
        <td>{{$pro->name}}</td>
        <td>{{$pro->price}}</td></td>
        <td>
          <button class="btn btn-sm btn-warning btnedit" data-price="{{$pro->price}}" data-name="{{$pro->name}}" data-id="{{$pro->id}}"  data-bs-toggle="modal" data-bs-target="#editModal">Edit</button>
          <button class="btn btn-sm btn-danger "  data-bs-toggle="modal" data-bs-target="#deleteModal">Delete</button>
          <!-- Delete Modal -->
                <div class="modal fade" id="deleteModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                    <form action="{{route('destory',$pro->id)}}"  method="POST" >
                        @csrf
                        @method('DELETE')
                        <div class="modal-header">
                        <h5 class="modal-title">Delete Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                        Are you sure you want to delete <strong>{{$pro->name}}</strong>?
                        </div>
                        <div class="modal-footer">
                        <button class="btn btn-danger">Yes, Delete</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                    </div>
                </div>
                </div> 
        </td>
        @endforeach
      </tr>
    </tbody>
  </table>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{route('create')}}" method="POST" >
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Add Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control">
          </div>
          <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-success">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="btnform" action="" method="POST">
        @csrf
        @method('put')
        <div class="modal-header">
          <h5 class="modal-title">Edit Product A</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Name</label>
            <input type="text" id="inname" value="" name="name" class="form-control">
          </div>
          <div class="mb-3">
            <label>Price</label>
            <input type="number" id="inprice" step="0.01" value="" name="price" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-success">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function(){
        $('.btnedit').click(function(){
           let id    = $(this).data('id');
           let name  = $(this).data('name');
           let price = $(this).data('price');
           $('#inname').val(name);
           $('#inprice').val(price);
           console.log(id);
           $('#editId').val(id);
           $('#btnform').attr('action','/'+id);
        })
        $('.btndelete').click(function(){
            let id = $(this).data('id');
            console.log(id);
            
        })
    })
</script>
</body>
</html>
