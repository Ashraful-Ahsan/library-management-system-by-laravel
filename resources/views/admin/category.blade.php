<!DOCTYPE html>
<html lang="en">
  <head>
    @include('admin.css')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <style>
        .div_center{
            text-align: center;
            margin: auto;
        }

        .cat_label{
            font-size: 30px;
            font-weight: bold;
            padding: 30px;
            color: white;

        }

        .center{
            margin: auto;
            width: 50%;
            text-align: center;
            margin-top: 50px;
            border: 1px solid white;
            padding: 10px;
        }
        th{
            background-color: skyblue;
            padding: 10px;
        }
        tr{
            border: 1px solid white;
            padding: 10px;
        }
    </style>

  </head>

  <body>
    <!-- Sidebar -->
    @include('admin.sidebar')

    <!-- Main content -->
    <div class="content container-xxl min-vh-100">
      <!-- Navbar -->
      @include('admin.header')





      <div class="div_center">

        <div>
            @if(session()->has('message'))

            <div class="alert alert-success">
                {{session()->get('message')}}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true"></button>
            </div>



            @endif
        </div>

        <h1 class="cat_label">Add Category</h1>
        <form action="{{url('add_category')}}" method="Post">

            @csrf

        <span style="padding-right: 15px">
            <label>Category Name</label>

        <input type="text" name="category" required>
        </span>
        <input class="btn btn-primary" type="submit" value="Add Category">

        </form>

        <table class="center">
            <tr>
                <th>Category Name</th>
                <th>Action</th>
            </tr>

            @foreach ($data as $data )


            <tr>
  <td>{{ $data->cat_title }}</td>
  <td>

    <a class="btn btn-info mr-2" href="{{ url('edit_category', $data->id) }}">Update</a>


    <a onclick="confirmation(event)" class="btn btn-danger" href="{{ url('cat_delete', $data->id) }}">Delete</a>
  </td>
</tr>
@endforeach
</table>

</div>

@include('admin.footer')

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script type="text/javascript">
  function confirmation(ev) {
    ev.preventDefault();
    var urlToRedirect = ev.currentTarget.getAttribute('href');
    console.log(urlToRedirect);

    swal({
      title: "Are you sure to delete this?",
      text: "You will not be able to revert this!",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete) => {
      if (willDelete) {
        window.location.href = urlToRedirect;
      }
    });
  }
</script>

  </body>
</html>




