<?php
include "includes/apis.php";
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // echo $id;
    $gallery = null;
    foreach ($photo_data['data']  as $data) {
        if ($data['id'] == $id) {
            $gallery = $data;
            break;
        }
    }
  }

?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Gallery | Life at Allenhouse Public School</title>
    <?php include "includes/head.php" ?>
    <link rel="canonical" href="https://www.allenhouseschools.com/gallery" />
    <meta name="description" content="Explore our vibrant school life through images of academic events, sports, and cultural celebrations.">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
</head>

<body>

    <?php include "includes/header.php" ?>

    <div class="main relative  mb-[40px] ">
       
            <div class="sm:w-full sm:max-w-screen-xl sm:mx-auto mx-3">
               
                <!-- <div>
                    <div class="select">
                        <select class="select-control">
                            <option value="1">ALL</option>
                            <option value="2">No JS</option>
                            <option value="3">Nice!</option>
                        </select>
                    </div>
                    <hr class="h-[20px] text-gray-500">
                </div> -->
            </div>
        </div>
         <div class="main relative   mb-[120px]">
                <div class="bg-center">
                    <div class="2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3 mx-3 mt-5 mb-10">
                        <div class="mt-8 mb-8 text-center">
                            <h2 class="text-[24px] font-[600] mb-2">Description</h2>
                            <p class="text-gray-500"><?php echo $gallery['content']; ?></p>
                        </div>
                        <div id="photoGallerys" class="grid gap-2 grid-flow-row-dense xl:grid-cols-4 lg:grid-cols-3 md:grid-cols-3 grid-cols-2">
  
                           <?php foreach ($gallery['media'] as $gallery) { ?>
                                <a href="<?= htmlspecialchars($gallery['media_url']) ?>" data-fancybox="gallery">
                                    <img src="<?= htmlspecialchars($gallery['media_url']) ?>" alt="Photo" class="rounded shadow-lg h-[250px] w-[100%] object-cover">
                                </a>

                            <?php } ?>
                        </div>
                    </div>
                </div>

            </div>


    </div>
    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>
  <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind('[data-fancybox="gallery"]', {
            Thumbs: {
                showOnStart: false
            }
        });
    </script>
    <script>
        Fancybox.bind("[data-fancybox]", {
            buttons: [
                "slideShow",
                "thumbs",
                "zoom",
                "fullScreen",
                "share",
                "close"
            ],
            loop: false,
            protect: true
        });
    </script>
   
    <script>
    var glide01 = new Glide('.glide-04', {
        type: 'carousel',
        focusAt: 'center',
        perView: 3.5,
        autoplay: 3500,
        animationDuration: 700,
        gap: 24,
        classes: {
            activeNav: '[&>*]:bg-slate-700',
        },
        breakpoints: {
            1024: {
                perView: 2
            },
            640: {
                perView: 1
            }
        },
    });

    glide01.mount();
    </script>
</body>

</html>