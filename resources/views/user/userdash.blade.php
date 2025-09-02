<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Dashboard User</title>

    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css" integrity="sha384-9gVQ4dYFwwWSjIDZnLEWnxCjeSWFphJiwGPXr1jddIhOegiu1FwO5qRGvFXOdJZ4" crossorigin="anonymous">
    <!-- Our Custom CSS -->
    <link rel="stylesheet" href="/cihuy.css">
    <link href="bootstrap/dist/css/cihuy.css" rel="stylesheet">

    <!-- Font Awesome JS -->
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
</head>
<style>

.gallery {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.card {
    width: 250px;
    height: 250px;
    border: 1px solid #ccc;
    border-radius: 5px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    margin-left: 30px;
}

.card img {
    height: 160px;
    width: 150px;
    margin-left: 50px;
    margin-top: 10px;
}

.container {
    padding: 20px;
}

.pinjam-button {
    background-color: #4E8FEF;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
    margin-left: 55px;
}


</style>
<body>
    <div class="wrapper">
        
        <!-- Sidebar  -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3>Manajemen Barang</h3>
            </div>

            <ul class="list-unstyled components">
                <p>Side Menu</p>
                <li class="active">
                <li>
                    <a href="/userdash">Dashboard</a>
                </li>
                <li>
                    @auth
                <div>
                  <form action="/logout" method="post">
                    @csrf
                  <a href=""><button type="submit">logout</button></a></form>
                </div>
                @else
                  <div><a href="/login">Login</a></div>
                @endauth
                </li>
            </ul>

        </nav>

        <!-- Page Content  -->
        <div id="content">
                <div class="container-fluid">
                    <div class="navtop"><p class="ucap">Selamat Datang  {{auth()->user()->name}}</p></div>
                </div>

    <div class="gallery">
        @foreach($show as $item)
            <div class="card">
                <td><center>{{$item->nama_barang}}</center></td>
                <img src="{{ asset('storage/'. $item->gambar_barang)}}" alt="" style="">
                <div class="container">
                        <a class="pinjam-button" href="/userdash/{{$item->id}}/edit">Pinjam</a></td>
                </div>
            </div>
        @endforeach
    </div>

        </div>
    </div>
</main>

    
    <!-- jQuery CDN - Slim version (=without AJAX) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <!-- Popper.JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" integrity="sha384-cs/chFZiN24E4KMATLdqdvsezGxaGsi4hLGOzlXwp5UZB1LY//20VyM2taTB4QvJ" crossorigin="anonymous"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js" integrity="sha384-uefMccjFJAIv6A+rW+L4AHf99KvxDjWSu1z9VI8SKNVmz4sk7buKt/6v9KI65qnm" crossorigin="anonymous"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
            });
        });
    </script>
    
</body>

</html>