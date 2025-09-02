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
    <link rel="stylesheet" href="/cihuy.css">
    <link href="bootstrap/dist/css/cihuy.css" rel="stylesheet">

    <!-- Font Awesome JS -->
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
</head>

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
                    <form action="/dashboard" method="post" enctype="multipart/form-data">
                        @csrf
                        <h1 class="h3 mb-3 fw-normal">Tambah Barang</h1>
                        <div class="form-floating">
                    <label for="nama_barang">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" id="nama_barang" placeholder="" required value="{{old('nama_barang')}}">
                    @error('nama_barang')
                    <div class="invalid-feedback">
                      {{$message}}
                    </div>
                    @enderror
                  </div><br>
            
                  <div class="form-floating">
                    <label for="kategori_id">Kategori Barang</label>
                    <select name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror"
                        id="kategori_id" placeholder="kategori_id" required value="{{ old('kategori_id') }}">
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}">{{ $item->nama_kategori }}</option>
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
                        <input type="integer" name="stock" class="form-control @error('stock') is-invalid @enderror" id="stock" placeholder="" required value="{{old('stock')}}">
                        @error('stock')
                        <div class="invalid-feedback">
                          {{$message}}
                        </div>
                        @enderror
                      </div><br>
            
                <div class="form-floating">
                    <label for="produksi_barang">Produksi Barang</label>
                  <input type="text" name="produksi_barang" class="form-control @error('produksi_barang') is-invalid @enderror" id="produksi_barang" placeholder="" required value="{{old('produksi_barang')}}">
                  @error('produksi_barang')
                    <div class="invalid-feedback">
                      {{$message}}
                    </div>
                    @enderror
                </div><br>

                <div class="form-floating">
                    <label for="gambar_barang">Gambar Barang</label>
                  <input type="file" name="gambar_barang" class="form-control @error('gambar_barang') is-invalid @enderror" id="gambar_barang" placeholder="" required value="{{old('gambar_barang')}}">
                  @error('gambar_barang')
                    <div class="invalid-feedback">
                      {{$message}}
                    </div>
                    @enderror
                </div><br>
            
                <div class="form-floating">
                    <label for="tanggal_masuk">Tanggal Masuk Barang</label>
                    <input type="date" name="tanggal_masuk" class="form-control @error('tanggal_masuk') is-invalid @enderror" id="tanggal_masuk" placeholder="tanggal_masuk" required value="{{old('tanggal_masuk')}}">
                    @error('tanggal_masuk')
                    <div class="invalid-feedback">
                      {{$message}}
                    </div>
                    @enderror
                  </div><br>
            
            
                <button class="btn btn-primary w-60 py-2" type="submit">Tambahkan</button>   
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
        <script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
    </script>
    
</body>

</html>