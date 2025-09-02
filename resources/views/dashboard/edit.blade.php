<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Dashboard Admin</title>

    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css" integrity="sha384-9gVQ4dYFwwWSjIDZnLEWnxCjeSWFphJiwGPXr1jddIhOegiu1FwO5qRGvFXOdJZ4" crossorigin="anonymous">
    <!-- Our Custom CSS -->
    <link href="bootstrap/dist/css/cihuy.css" rel="stylesheet">

    <!-- Font Awesome JS -->
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
</head>
<style>

/*`
    DEMO STYLE
*/

@import "https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700";
body {
    font-family: 'Poppins', sans-serif;
    background: #fafafa;
}

p {
    font-family: 'Poppins', sans-serif;
    font-size: 1.1em;
    font-weight: 300;
    line-height: 1.7em;
    color: #999;
}

a,
a:hover,
a:focus {
    color: inherit;
    text-decoration: none;
    transition: all 0.3s;
}

.navbar {
    padding: 15px 10px;
    background: #ffffff;
    border: none;
    border-radius: 0;
    margin-bottom: 20px;
    box-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
}

.navbar-btn {
    box-shadow: none;
    outline: none !important;
    border: none;
}

.navtop{
    background-color: #4E8FEF;
    height: 70px;
    width: 1180px;
    margin-bottom: 20px;
}
.line {
    width: 100%;
    height: 1px;
    border-bottom: 1px dashed #ddd;
    margin: 40px 0;
}

/* ---------------------------------------------------
    SIDEBAR STYLE
----------------------------------------------------- */

.wrapper {
    display: flex;
    width: 100%;
    align-items: stretch;
}

#sidebar {
    min-width: 250px;
    max-width: 250px;
    background: #4e8fef;
    color: #fff;
    transition: all 0.3s;
}

#sidebar.active {
    margin-left: -250px;
}

#sidebar .sidebar-header {
    padding: 20px;
    background: #4E8FEF;
}

#sidebar ul.components {
    padding: 20px 0;
    border-bottom: 1px solid #47748b;
}

#sidebar ul p {
    color: #fff;
    padding: 10px;
}

#sidebar ul li a {
    padding: 10px;
    font-size: 1.1em;
    display: block;
}

#sidebar ul li a:hover {
    color: #7386D5;
    background: #fff;
}

#sidebar ul li.active>a,
a[aria-expanded="true"] {
    color: #fff;
    background: #4E8FEF;
}

a[data-toggle="collapse"] {
    position: relative;
}

.dropdown-toggle::after {
    display: block;
    position: absolute;
    top: 50%;
    right: 20px;
    transform: translateY(-50%);
}

ul ul a {
    font-size: 0.9em !important;
    padding-left: 30px !important;
    background: #4E8FEF;
}

ul.CTAs {
    padding: 20px;
}

ul.CTAs a {
    text-align: center;
    font-size: 0.9em !important;
    display: block;
    border-radius: 5px;
    margin-bottom: 5px;
}

a.download {
    background: #fff;
    color: #7386D5;
}

a.article,
a.article:hover {
    background: #6d7fcc !important;
    color: #fff !important;
}

/* ---------------------------------------------------
    CONTENT STYLE
----------------------------------------------------- */

#content {
    width: 100%;
    padding: 20px;
    min-height: 100vh;
    transition: all 0.3s;
}

/* ---------------------------------------------------
    MEDIAQUERIES
----------------------------------------------------- */

@media (max-width: 768px) {
    #sidebar {
        margin-left: -250px;
    }
    #sidebar.active {
        margin-left: 0;
    }
    #sidebarCollapse span {
        display: none;
    }
}

.tablen {
    border-collapse: separate;
    border-spacing: 40px 0;
  }

td {
    padding: 10px 0;
  }

</style>
<body>
    <div class="wrapper">
        
        <!-- Sidebar  -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3>Bootstrap Sidebar</h3>
            </div>

            <ul class="list-unstyled components">
                <p>Side Menu</p>
                <li class="active">
                <li>
                    <a href="/dashboard">Dashboard</a>
                </li>
                <li>
                    <a href="#pageSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Menu</a>
                    <ul class="collapse list-unstyled" id="pageSubmenu">
                        <li>
                            <a href="/tambah">Tambah Barang</a>
                        </li>
                        <li>
                            <a href="/post">Edit & Hapus </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="/datapinjam">Data Peminjam</a>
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
                    <div class="navtop">
                    </div>
                </div>

                <main class="form-signin w-80 m-auto">
                    <form action="/post/{{$barang->id}}" method="POST" enctype="multipart/form-data"> 
                    @csrf
                    @method('PUT')  
                        <h1 class="h3 mb-3 fw-normal">Edit Data Barang</h1>
                        <div class="form-floating">
                    <label for="nama_obat">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" id="nama_barang" placeholder="" value="{{$barang->nama_barang}}">
                    @error('nama_barang')
                    <div class="invalid-feedback">
                      {{$message}}
                    </div>
                    @enderror
                  </div><br>
            
                  <div class="form-floating">
                    <label for="kategori_id">Kategori Barang</label>
                    <select name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror"
                        id="kategori_id" placeholder="kategori_id">
                        @foreach ($kategori as $category)
                          <option value="{{ $category->id }}" {{ $category->id == $barang->kategori_id ? 'selected' : '' }}>{{ $category->nama_kategori }}</option>
                      @endforeach
                    </select>
            
                    @error('kategori_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                    </div><br>

                    <div class="form-floating">
                        <label for="stock">Stok Barang</label>
                        <input type="integer" name="stock" class="form-control @error('stock') is-invalid @enderror" id="stock" placeholder="" value="{{$barang->stock}}">
                        @error('stock')
                        <div class="invalid-feedback">
                          {{$message}}
                        </div>
                        @enderror
                      </div><br>
            
                <div class="form-floating">
                    <label for="produksi_barang">Produksi Barang</label>
                  <input type="text" name="produksi_barang" class="form-control @error('produksi_barang') is-invalid @enderror" id="produksi_barang" placeholder="" value="{{$barang->produksi_barang}}">
                  @error('pembuat_obat')
                    <div class="invalid-feedback">
                      {{$message}}
                    </div>
                    @enderror
                </div><br>

                <div class="form-floating">
                    <label for="gambar_barang">Gambar Barang</label>
                  <input type="file" name="gambar_barang" class="form-control @error('gambar_barang') is-invalid @enderror" id="gambar_barang" placeholder="">
                  @error('pembuat_obat')
                    <div class="invalid-feedback">
                      {{$message}}
                    </div>
                    @enderror
                </div><br>
            
                <div class="form-floating">
                    <label for="tanggal_masuk">Tanggal Masuk Barang</label>
                    <input type="date" name="tanggal_masuk" class="form-control @error('tanggal_kadaluwarsa') is-invalid @enderror" id="tanggal_kadaluwarsa" placeholder="tanggal_kadaluwarsa" value="{{$barang->tanggal_masuk}}">
                    @error('tanggal_kadaluwarsa')
                    <div class="invalid-feedback">
                      {{$message}}
                    </div>
                    @enderror
                  </div><br>            
                <button class="btn btn-primary w-60 py-2" type="submit">Update</button>   
                </form>
        </div>
    </div>

    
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