<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>E-com project</title>
{{-- 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
--}}
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">


</head> 
<body>
   @include('header')
    @yield('content')
    @include('footer')
</body>
<style>
    .custom-login{
        height: 500px;
        padding-top: 100px;
    }
    img.slider-img
    {
        width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 8px; /* Optional: Adds rounded corners */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Optional: Adds slight shadow */
     }
    
    .custom-product
    {
        height: 600px;
    }
    .slider-text{
        background-color: #224444 !important;
    }
    
    .trending-img
    {
        height: 100px;
    }
    .trending-item{
        float: left;
        width: 20%;
    }
    
    .trending-img
    {
        width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    .trending-item{
        float: left;
        width: 20%;
        background: #fff;
        padding: 10px;
        border-radius: 10px;
        transition: transform 0.3s;
    }
    .trending-wrapper {
    margin-top: 40px;
}
    .detail-img
    {
        height: 400px;
    }
   .search-box {
  min-width: 200px;
 }



.custom-product {
    margin-top: 40px;
    margin-bottom: 40px;
}

.trending-wrapper {
    padding: 20px;
    background-color: #f9f9f9;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.searched-item {
    background-color: #ffffff;
    padding: 20px;
    border-radius: 12px;
    transition: transform 0.3s, box-shadow 0.3s;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    height: 100%;
}

.searched-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
}

.trending-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 15px;
}

.searched-item h2 {
    font-size: 25px;
    font-weight: 600;
    margin-bottom: 10px;
    color: #333;
}

.searched-item h5 {
    font-size: 50px;
    color: #666;
}

.btn-secondary {
    margin-bottom: 20px;
}

.trending-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 6px;
}

.trending-wrapper {
    margin: 30px 0;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px; /* creates space between items */
}

.trending-item {
    width: 200px; /* adjust as needed */
    text-align: center;
    margin-bottom: 20px;
}

.trending-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
.trending-item:hover {
    transform: scale(1.02);
}
/* Align dropdown to the right */
.navbar .dropdown {
    margin-left: 20px; /* Add space from the search form */
    margin-right: 50px;
    list-style: none; /* Optional: space from edge of navbar */
}

/* Optional: Make dropdown menu align to right */
.navbar .dropdown-menu {
    right: 0;
    left: auto;
}
.custom-login {
    height: 500px;
    padding-top: 100px;
}

.custom-login form {
    background: #f9f9f9;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}


</style>
<script>
document.querySelector('form').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault(); // Stops form from submitting on Enter
    }
});
</script>

</html>