<!DOCTYPE html>
<html lang="en">
  <head>
    @include('admin.css')

    <style>
        .div_deg{
            text-align: center;
            margin: auto;

        }

        .title_deg{
            color: white;
            padding: 40px;
            font-size: 30px;
            font-weight: bold;
        }
    </style>
  </head>

  <body>
    <!-- Sidebar -->
    @include('admin.sidebar')

    <!-- Main content -->
    <div class="content">
      <!-- Navbar -->
      @include('admin.header')


      <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">
                <div class="div_deg">
                    <h2 class="title_deg">Update Category</h2>

                    <form action="{{ url('update_category', $data->id) }}" method="post">
                        @csrf
                        <label for="">Category Name</label>
                        <input class="text-black" type="text" name="cat_name" value="{{ $data->cat_title }}">
                        <input type="submit" class="btn btn-info" value="Update">
                    </form>
                </div>
            </div>
        </div>
      </div>



      <!-- Footer -->




      @include('admin.footer')
  </body>
</html>



