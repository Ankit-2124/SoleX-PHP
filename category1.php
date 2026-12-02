<?php

include "header.php";
include "connect1.php";


/* =====================================================
   GET CATEGORIES
===================================================== */

$query = "
    SELECT *
    FROM tbl_category
    ORDER BY cid ASC
";

$result = mysqli_query(
    $con,
    $query
);

$categories = [];

if ($result) {

    while (
        $row = mysqli_fetch_assoc($result)
    ) {

        $categories[] = $row;
    }
}

?>

<style>
    /* =====================================================
   SOLEX CATEGORY PAGE
===================================================== */

    .solex-category-page {

        background: #f7f8f9;

        min-height: 75vh;

        padding: 45px 0 65px;

    }


    .solex-category-container {

        width: 100%;

        max-width: 1650px;

        margin: 0 auto;

        padding:
            0 15px;

    }


    /* =====================================================
   HEADING
===================================================== */

    .solex-category-heading {

        text-align: center;

        margin-bottom: 30px;

    }


    .solex-category-eyebrow {

        color: #198754;

        font-size: 11px;

        font-weight: 800;

        letter-spacing: 2px;

        text-transform: uppercase;

        margin-bottom: 8px;

    }


    .solex-category-title {

        color: #181818;

        font-size:
            clamp(30px, 4vw, 44px);

        font-weight: 800;

        letter-spacing: -.7px;

        margin: 0 0 8px;

    }


    .solex-category-subtitle {

        color: #777;

        font-size: 14px;

        margin: 0 auto;

        max-width: 600px;

    }


    /* =====================================================
   SLIDER WRAPPER
===================================================== */

    .category-slider {

        position: relative;

        width: 100%;

        overflow: hidden;

    }


    .category-track {

        display: flex;

        gap: 16px;

        will-change: transform;

        user-select: none;

    }


    .category-item {

        flex:
            0 0 calc(25% - 12px);

        min-width: 0;

    }


    /* =====================================================
   CATEGORY CARD
===================================================== */

    .solex-category-card {

        background: #fff;

        border: 1px solid #e8ebed;

        border-radius: 20px;

        overflow: hidden;

        height: 100%;

        box-shadow:
            0 8px 28px rgba(0, 0, 0, .055);

        transition:
            transform .3s ease,
            box-shadow .3s ease;

    }


    .solex-category-card:hover {

        transform: translateY(-6px);

        box-shadow:
            0 18px 38px rgba(0, 0, 0, .11);

    }


    /* =====================================================
   IMAGE
===================================================== */

    .solex-category-image-box {

        height: 245px;

        background: #f3f4f4;

        overflow: hidden;

    }


    .solex-category-image {

        width: 100%;

        height: 100%;

        object-fit: cover;

        display: block;

        transition:
            transform .45s ease;

    }


    .solex-category-card:hover .solex-category-image {

        transform: scale(1.05);

    }


    .solex-category-placeholder {

        width: 100%;

        height: 100%;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #9da4a8;

    }


    .solex-category-placeholder i {

        font-size: 55px;

    }


    /* =====================================================
   BODY
===================================================== */

    .solex-category-body {

        padding: 18px;

        text-align: center;

        min-height: 150px;

        display: flex;

        flex-direction: column;

    }


    .solex-category-name {

        color: #171717;

        font-size: 18px;

        font-weight: 800;

        margin-bottom: 7px;

    }


    .solex-category-description {

        color: #858a8d;

        font-size: 12px;

        line-height: 1.6;

        margin-bottom: 15px;

    }


    /* =====================================================
   BUTTON
===================================================== */

    .solex-category-btn {

        margin-top: auto;

        width: 100%;

        border-radius: 11px !important;

        background: #20252b !important;

        border-color: #20252b !important;

        color: #fff !important;

        font-size: 12px !important;

        font-weight: 800 !important;

        padding: 11px 12px !important;

        transition: .25s ease;

    }


    .solex-category-btn:hover {

        background: #000 !important;

        border-color: #000 !important;

        transform: translateY(-1px);

    }


    /* =====================================================
   SLIDER BUTTONS
===================================================== */

    .category-arrow {

        position: absolute;

        top: 50%;

        transform: translateY(-50%);

        width: 42px;

        height: 42px;

        border: 0;

        border-radius: 50%;

        background: #20252b;

        color: #fff;

        display: flex;

        align-items: center;

        justify-content: center;

        z-index: 10;

        box-shadow:
            0 6px 18px rgba(0, 0, 0, .18);

        transition: .25s ease;

    }


    .category-arrow:hover {

        background: #000;

        transform:
            translateY(-50%) scale(1.06);

    }


    .category-prev {

        left: 8px;

    }


    .category-next {

        right: 8px;

    }


    /* =====================================================
   EMPTY
===================================================== */

    .solex-category-empty {

        background: #fff;

        border: 1px dashed #d9dddf;

        border-radius: 20px;

        text-align: center;

        padding: 70px 20px;

    }


    .solex-category-empty i {

        font-size: 50px;

        color: #9ca3a7;

    }


    /* =====================================================
   TABLET
===================================================== */

    @media (max-width: 1199px) {

        .category-item {

            flex:
                0 0 calc(33.333% - 11px);

        }

    }


    /* =====================================================
   SMALL TABLET
===================================================== */

    @media (max-width: 767px) {

        .category-item {

            flex:
                0 0 calc(50% - 8px);

        }

        .category-track {

            gap: 12px;

        }

        .category-arrow {

            width: 38px;

            height: 38px;

        }

    }


    /* =====================================================
   MOBILE
===================================================== */

    @media (max-width: 575px) {

        .solex-category-page {

            padding:
                30px 0 45px;

        }

        .solex-category-container {

            padding:
                0 10px;

        }

        .solex-category-heading {

            margin-bottom: 22px;

        }

        .solex-category-title {

            font-size: 29px;

        }

        .solex-category-subtitle {

            font-size: 13px;

        }

        .category-item {

            flex:
                0 0 calc(50% - 6px);

        }

        .solex-category-image-box {

            height: 165px;

        }

        .solex-category-body {

            padding: 13px;

            min-height: 125px;

        }

        .solex-category-name {

            font-size: 14px;

        }

        .solex-category-description {

            font-size: 10px;

            margin-bottom: 10px;

        }

        .solex-category-btn {

            font-size: 10px !important;

            padding:
                9px 7px !important;

        }

        .category-arrow {

            width: 34px;

            height: 34px;

            font-size: 13px;

        }

    }
</style>


<!-- =====================================================
     CATEGORY PAGE
===================================================== -->

<section class="solex-category-page">


    <div class="solex-category-container">


        <!-- =================================================
             HEADING
        ================================================== -->

        <div class="solex-category-heading">


            <div class="solex-category-eyebrow">

                Explore SoleX

            </div>


            <h1 class="solex-category-title">

                Shop By Category

            </h1>


            <p class="solex-category-subtitle">

                Find the perfect footwear for
                every style and occasion.

            </p>


        </div>



        <?php if (
            count($categories) > 0
        ) { ?>


            <!-- =================================================
                 SLIDER
            ================================================== -->

            <div
                class="category-slider"
                id="categorySlider">


                <!-- PREVIOUS -->

                <button
                    type="button"
                    class="category-arrow category-prev"
                    id="categoryPrev"
                    aria-label="Previous Category">


                    <i
                        class="bi bi-chevron-left">
                    </i>


                </button>



                <!-- TRACK -->

                <div
                    class="category-track"
                    id="categoryTrack">


                    <?php foreach (
                        $categories
                        as $category
                    ) { ?>


                        <div
                            class="category-item">


                            <div
                                class="card solex-category-card">


                                <!-- IMAGE -->

                                <div
                                    class="solex-category-image-box">


                                    <?php

                                    $categoryImage =
                                        isset(
                                            $category['cpic']
                                        )
                                        ? trim(
                                            (string)
                                            $category['cpic']
                                        )
                                        : "";


                                    $categoryImagePath =
                                        "";


                                    if (
                                        !empty($categoryImage)
                                    ) {


                                        $cleanImage =
                                            str_replace(
                                                "\\",
                                                "/",
                                                $categoryImage
                                            );


                                        if (
                                            strpos(
                                                $cleanImage,
                                                "uploads/"
                                            ) === 0
                                        ) {

                                            $categoryImagePath =
                                                $cleanImage;
                                        } else {

                                            $categoryImagePath =
                                                "uploads/" .
                                                basename(
                                                    $cleanImage
                                                );
                                        }
                                    }

                                    ?>


                                    <?php if (
                                        !empty($categoryImagePath)
                                    ) { ?>


                                        <img
                                            src="<?php

                                                    echo htmlspecialchars(
                                                        $categoryImagePath
                                                    );

                                                    ?>"
                                            class="solex-category-image"
                                            alt="<?php

                                                    echo htmlspecialchars(
                                                        $category['cname']
                                                    );

                                                    ?>"
                                            draggable="false"
                                            loading="lazy"
                                            onerror="
                                                this.onerror=null;
                                                this.style.display='none';
                                                this.parentElement.innerHTML=
                                                '<div class=\'solex-category-placeholder\'><i class=\'bi bi-image\'></i></div>';
                                            ">


                                    <?php } else { ?>


                                        <div
                                            class="solex-category-placeholder">


                                            <i
                                                class="bi bi-image">
                                            </i>


                                        </div>


                                    <?php } ?>


                                </div>



                                <!-- BODY -->

                                <div
                                    class="solex-category-body">


                                    <h2
                                        class="solex-category-name">


                                        <?php

                                        echo htmlspecialchars(
                                            $category['cname']
                                        );

                                        ?>


                                    </h2>


                                    <p
                                        class="solex-category-description">


                                        Explore premium
                                        <?php

                                        echo htmlspecialchars(
                                            strtolower(
                                                $category['cname']
                                            )
                                        );

                                        ?>


                                        from SoleX.


                                    </p>


                                    <a
                                        href="product1.php?cid=<?php echo (int)$category['cid']; ?>"
                                        class="btn solex-category-btn">


                                        <i
                                            class="bi bi-bag-shopping me-2">
                                        </i>


                                        Explore Products


                                    </a>


                                </div>


                            </div>


                        </div>


                    <?php } ?>


                </div>



                <!-- NEXT -->

                <button
                    type="button"
                    class="category-arrow category-next"
                    id="categoryNext"
                    aria-label="Next Category">


                    <i
                        class="bi bi-chevron-right">
                    </i>


                </button>


            </div>


        <?php } else { ?>


            <!-- =================================================
                 EMPTY
            ================================================== -->

            <div
                class="solex-category-empty">


                <i
                    class="bi bi-folder2-open">
                </i>


                <h4
                    class="fw-bold mt-3">

                    No Categories Found

                </h4>


                <p
                    class="text-muted mb-0">

                    Categories will appear here
                    once they are added.

                </p>


            </div>


        <?php } ?>


    </div>


</section>



<script>
    /* =====================================================
   SOLEX CATEGORY INFINITE SLIDER
===================================================== */

    document.addEventListener(
        "DOMContentLoaded",
        function() {


            const slider =
                document.getElementById(
                    "categorySlider"
                );


            const track =
                document.getElementById(
                    "categoryTrack"
                );


            const nextButton =
                document.getElementById(
                    "categoryNext"
                );


            const prevButton =
                document.getElementById(
                    "categoryPrev"
                );


            if (
                !slider ||
                !track ||
                !nextButton ||
                !prevButton
            ) {

                return;

            }


            let originalCards =
                Array.from(
                    track.children
                );


            let total =
                originalCards.length;


            let visible = 4;

            let index = 0;

            let timer = null;

            let itemWidth = 0;

            let dragging = false;

            let startX = 0;

            let currentX = 0;



            /* =================================================
               VISIBLE ITEMS
            ================================================= */

            function getVisible() {


                if (
                    window.innerWidth <= 575
                ) {

                    return 2;

                }


                if (
                    window.innerWidth <= 767
                ) {

                    return 2;

                }


                if (
                    window.innerWidth <= 1199
                ) {

                    return 3;

                }


                return 4;

            }



            /* =================================================
               ITEM WIDTH
            ================================================= */

            function getItemWidth() {


                const firstItem =
                    track.querySelector(
                        ".category-item"
                    );


                if (!firstItem) {

                    return 0;

                }


                const style =
                    window.getComputedStyle(
                        track
                    );


                const gap =
                    parseFloat(
                        style.columnGap ||
                        style.gap ||
                        0
                    );


                return (
                    firstItem
                    .getBoundingClientRect()
                    .width + gap
                );

            }



            /* =================================================
               POSITION
            ================================================= */

            function setPosition(
                animate = true
            ) {


                itemWidth =
                    getItemWidth();


                if (!itemWidth) {

                    return;

                }


                track.style.transition =
                    animate ?
                    "transform .55s ease" :
                    "none";


                track.style.transform =
                    "translateX(-" +
                    (
                        index *
                        itemWidth
                    ) +
                    "px)";

            }



            /* =================================================
               SETUP INFINITE LOOP
            ================================================= */

            function setup() {


                visible =
                    getVisible();


                track.innerHTML =
                    "";


                /*
                 * If there are not enough
                 * categories to create loop,
                 * simply display them.
                 */

                if (
                    total <= visible
                ) {


                    originalCards.forEach(
                        function(card) {

                            track.appendChild(
                                card.cloneNode(true)
                            );

                        }
                    );


                    index = 0;

                    setPosition(false);

                    return;

                }



                /* =============================================
                   CLONE LAST ITEMS
                ============================================== */

                for (
                    let i =
                        total - visible;

                    i < total;

                    i++
                ) {


                    track.appendChild(

                        originalCards[i]
                        .cloneNode(true)

                    );

                }



                /* =============================================
                   ORIGINAL ITEMS
                ============================================== */

                originalCards.forEach(
                    function(card) {

                        track.appendChild(
                            card.cloneNode(true)
                        );

                    }
                );



                /* =============================================
                   CLONE FIRST ITEMS
                ============================================== */

                for (
                    let i = 0;

                    i < visible;

                    i++
                ) {


                    track.appendChild(

                        originalCards[i]
                        .cloneNode(true)

                    );

                }


                index =
                    visible;


                setPosition(false);

            }



            /* =================================================
               NEXT
            ================================================= */

            function next() {


                if (
                    total <= visible ||
                    dragging
                ) {

                    return;

                }


                index++;


                setPosition(true);

            }



            /* =================================================
               PREVIOUS
            ================================================= */

            function previous() {


                if (
                    total <= visible ||
                    dragging
                ) {

                    return;

                }


                index--;


                setPosition(true);

            }



            /* =================================================
               INFINITE LOOP RESET
            ================================================= */

            track.addEventListener(
                "transitionend",
                function() {


                    if (
                        index >=
                        total + visible
                    ) {


                        index =
                            visible;


                        setPosition(false);

                    }


                    if (
                        index < visible
                    ) {


                        index =
                            total +
                            visible -
                            1;


                        setPosition(false);

                    }

                }
            );



            /* =================================================
               AUTO PLAY
            ================================================= */

            function startAuto() {


                stopAuto();


                if (
                    total > visible
                ) {


                    timer =
                        setInterval(
                            next,
                            2500
                        );

                }

            }



            function stopAuto() {


                if (
                    timer !== null
                ) {


                    clearInterval(
                        timer
                    );


                    timer = null;

                }

            }



            /* =================================================
               BUTTONS
            ================================================= */

            nextButton.addEventListener(
                "click",
                function() {

                    next();

                    startAuto();

                }
            );


            prevButton.addEventListener(
                "click",
                function() {

                    previous();

                    startAuto();

                }
            );



            /* =================================================
               MOUSE DRAG
            ================================================= */

            slider.addEventListener(
                "mousedown",
                function(event) {


                    if (
                        total <= visible
                    ) {

                        return;

                    }


                    dragging = true;


                    startX =
                        event.clientX;


                    currentX =
                        event.clientX;


                    stopAuto();


                    itemWidth =
                        getItemWidth();


                    track.style.transition =
                        "none";


                    slider.style.cursor =
                        "grabbing";


                    event.preventDefault();

                }
            );



            document.addEventListener(
                "mousemove",
                function(event) {


                    if (
                        !dragging
                    ) {

                        return;

                    }


                    currentX =
                        event.clientX;


                    const difference =
                        currentX -
                        startX;


                    const position =
                        (
                            index *
                            itemWidth
                        ) -
                        difference;


                    track.style.transform =
                        "translateX(-" +
                        position +
                        "px)";

                }
            );



            document.addEventListener(
                "mouseup",
                function() {


                    if (
                        !dragging
                    ) {

                        return;

                    }


                    dragging = false;


                    slider.style.cursor =
                        "";


                    const difference =
                        currentX -
                        startX;


                    if (
                        difference < -50
                    ) {

                        index++;

                    } else if (
                        difference > 50
                    ) {

                        index--;

                    }


                    setPosition(true);


                    startAuto();

                }
            );



            /* =================================================
               TOUCH SWIPE
            ================================================= */

            slider.addEventListener(
                "touchstart",
                function(event) {


                    if (
                        total <= visible
                    ) {

                        return;

                    }


                    dragging = true;


                    startX =
                        event.touches[0]
                        .clientX;


                    currentX =
                        startX;


                    stopAuto();


                    itemWidth =
                        getItemWidth();


                    track.style.transition =
                        "none";

                }, {
                    passive: true
                }
            );



            slider.addEventListener(
                "touchmove",
                function(event) {


                    if (
                        !dragging
                    ) {

                        return;

                    }


                    currentX =
                        event.touches[0]
                        .clientX;


                    const difference =
                        currentX -
                        startX;


                    const position =
                        (
                            index *
                            itemWidth
                        ) -
                        difference;


                    track.style.transform =
                        "translateX(-" +
                        position +
                        "px)";

                }, {
                    passive: true
                }
            );



            slider.addEventListener(
                "touchend",
                function() {


                    if (
                        !dragging
                    ) {

                        return;

                    }


                    dragging = false;


                    const difference =
                        currentX -
                        startX;


                    if (
                        difference < -50
                    ) {

                        index++;

                    } else if (
                        difference > 50
                    ) {

                        index--;

                    }


                    setPosition(true);


                    startAuto();

                }
            );



            /* =================================================
               RESIZE
            ================================================= */

            let resizeTimer;


            window.addEventListener(
                "resize",
                function() {


                    clearTimeout(
                        resizeTimer
                    );


                    resizeTimer =
                        setTimeout(
                            function() {


                                setup();


                            },
                            200
                        );

                }
            );



            /* =================================================
               START
            ================================================= */

            setup();

            startAuto();


            /* =================================================
               PAUSE ON HOVER
            ================================================= */

            slider.addEventListener(
                "mouseenter",
                function() {

                    stopAuto();

                }
            );


            slider.addEventListener(
                "mouseleave",
                function() {

                    startAuto();

                }
            );

        }
    );
</script>


<?php

include "footer.php";

?>