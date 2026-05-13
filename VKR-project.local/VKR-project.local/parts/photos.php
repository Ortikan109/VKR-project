<?php
  $path = 'images/photos';
  if(!is_dir($path))
    mkdir("$path");  
?>



<style>
  .photos {
    border: 2px solid rgb(60, 129, 166);
    border-radius: 10px;
  }
  .photos-img {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-around;
  }

  .photos-a {
    width: 400px;
    height: 400px;
    margin-bottom: 10px;
    margin-top: 10px;
    padding-right: 5px;
    & img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 10px;
      border: 2px solid rgb(191, 172, 150);
    }
  }

  .panel {
    padding: 20px;
    margin: 10px;
    background-color: bisque;
    border-radius: 10px;
  }
</style>




<section class="photos">
    <section class="panel">
      <form action="/POST/load_photos.php" enctype="multipart/form-data" method="POST">
        <input type="file" name="photo">
        <input type="submit" value="Загрузить фотто">
      </form>
    </section>
    <h2 class="photos-header">Наши фото </h2>
    <div class="photos-img">
      <a class="photos-a" href=""><img src="/images/photos/IMG_20260512_151206_203.jpg"></a>
      <a class="photos-a" href=""><img src="/images/photos/IMG_20260512_151208_213.jpg"></a>
      <a class="photos-a" href=""><img src="/images/photos/IMG_20260512_151209_949.jpg"></a>
      <a class="photos-a" href=""><img src="/images/photos/IMG_20260512_151212_106.jpg"></a>
      <a class="photos-a" href=""><img src="/images/photos/IMG_20260512_151213_953.jpg"></a>
      <a class="photos-a" href=""><img src="/images/photos/IMG_20260512_151215_751.jpg"></a>
      <a class="photos-a" href=""><img src="/images/photos/IMG_20260512_151221_662.jpg"></a>
      <a class="photos-a" href=""><img src="/images/photos/IMG_20260512_151223_333.jpg"></a>
      <a class="photos-a" href=""><img src="/images/photos/IMG_20260512_151225_052.jpg"></a>
    </div>
    
    
</section>