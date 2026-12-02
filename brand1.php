<?php

include "header.php";
include "connect1.php";


//    GET ALL BRANDS

$query = "
    SELECT *
    FROM tbl_brand
    ORDER BY bid ASC
";
$result = mysqli_query(
    $con,
    $query
);


$brands = array();


if (
    $result &&
    mysqli_num_rows($result) > 0
) {

    while (
        $row =
        mysqli_fetch_assoc($result)
    ) {

        $brands[] = $row;
    }
}

?>

<style>
    /* SOLEX BRAND PAGE */

    .solex-brand-page {

        background: #f7f8f9;

        min-height: 75vh;

        padding: 45px 0 65px;

    }


    .solex-brand-container {

        width: 100%;

        max-width: 1650px;

        margin: 0 auto;

        padding:
            0 15px;

    }


    /* HEADING */

    .solex-brand-heading {

        text-align: center;

        margin-bottom: 30px;

    }


    .solex-brand-eyebrow {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 9px;

        color: #198754;

        font-size: 11px;

        font-weight: 800;

        letter-spacing: 2px;

        text-transform: uppercase;

        margin-bottom: 9px;

    }


    .solex-brand-eyebrow::before,
    .solex-brand-eyebrow::after {

        content: "";

        width: 28px;

        height: 1px;

        background: #198754;

        opacity: .55;

    }


    .solex-brand-title {

        color: #181818;

        font-family:
            Georgia,
            "Times New Roman",
            serif;

        font-size:
            clamp(30px,
                4vw,
                44px);

        font-weight: 700;

        letter-spacing: -.5px;

        margin: 0 0 9px;

    }


    .solex-brand-title span {

        color: #198754;

    }


    .solex-brand-subtitle {

        color: #777;

        font-size: 14px;

        line-height: 1.7;

        max-width: 650px;

        margin:
            0 auto;

    }


    /* SLIDER */

    .brand-slider {

        width: 100%;

        position: relative;

        overflow: hidden;

        cursor: grab;

        user-select: none;

        touch-action: pan-y;

    }


    .brand-slider.dragging {

        cursor: grabbing;

    }


    .brand-track {

        display: flex;

        gap: 12px;

        will-change: transform;

    }


    .brand-item {

        flex:
            0 0 calc(25% - 9px);

        min-width: 0;

    }


    /* BRAND CARD */

    .solex-brand-card {

        width: 100%;

        height: 100%;

        border: 0 !important;

        border-radius: 20px !important;

        overflow: hidden;

        background: #ffffff;

        box-shadow:
            0 6px 22px rgba(0,
                0,
                0,
                .08) !important;

        transition:
            transform .35s ease,
            box-shadow .35s ease;

    }


    .solex-brand-card:hover {

        transform:
            translateY(-8px);

        box-shadow:
            0 16px 35px rgba(0,
                0,
                0,
                .14) !important;

    }


    /* BRAND IMAGE */

    .solex-brand-image-box {

        width: 100%;

        height: 220px;

        background: #f5f6f6;

        overflow: hidden;

    }


    .solex-brand-image {

        width: 100%;

        height: 100%;

        display: block;

        user-select: none;

        -webkit-user-drag: none;

        object-fit: contain;

        object-position: center;

        padding: 20px;

        background: #fff;

        transition:
            transform .45s ease;

    }


    .solex-brand-card:hover .solex-brand-image {

        transform:
            scale(1.05);

    }


    /* IMAGE FALLBACK */

    .solex-brand-placeholder {

        width: 100%;

        height: 100%;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #969da1;

    }


    .solex-brand-placeholder i {

        font-size: 55px;

    }


    /* CARD BODY */
    .solex-brand-card .card-body {
        padding: 20px;
        text-align: center;
        display: flex;
        flex-direction: column;
    }

    .solex-brand-name {
        color: #222;
        font-size: 19px;
        font-weight: 800;

        line-height: 1.3;

        min-height: 25px;

        margin-bottom: 15px;

    }


    /* BRAND SHORT TEXT */
    .solex-brand-text {
        color: #858a8d;
        font-size: 12px;
        line-height: 1.6;
        margin:
            0 0 16px;

    }


    /* EXPLORE BUTTON */
    .solex-brand-btn {
        width: 100%;

        margin-top: auto;

        border-radius: 11px !important;

        padding:
            10px 12px !important;

        background: #20252b !important;

        border-color: #20252b !important;

        color: #fff !important;

        font-size: 12px !important;

        font-weight: 700 !important;

        transition: .25s ease;

    }


    .solex-brand-btn:hover {

        background: #000 !important;

        border-color: #000 !important;

        transform:
            translateY(-2px);

    }


    /* ARROWS */
    .brand-arrow {
        position: absolute;
        top: 50%;
        transform:
            translateY(-50%);

        width: 42px;

        height: 42px;

        z-index: 20;

        border: 0;

        border-radius: 50%;

        background: #20252b;

        color: #fff;

        display: flex;

        align-items: center;

        justify-content: center;

        box-shadow:
            0 6px 18px rgba(0,
                0,
                0,
                .18);

        transition: .25s ease;

    }


    .brand-arrow:hover {

        background: #000;

        transform:
            translateY(-50%) scale(1.06);

    }


    .brand-prev {

        left: 8px;

    }


    .brand-next {

        right: 8px;

    }


    /* EMPTY */
    .solex-brand-empty {

        background: #fff;

        border:
            1px dashed #d8dde0;

        border-radius: 20px;

        padding: 70px 20px;

        text-align: center;

    }


    .solex-brand-empty-icon {

        width: 72px;

        height: 72px;

        border-radius: 50%;

        background: #f0f2f3;

        color: #979da1;

        margin:
            0 auto 16px;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 28px;

    }


    .solex-brand-empty h3 {

        color: #222;

        font-family:
            Georgia,
            "Times New Roman",
            serif;

        font-weight: 800;

        margin-bottom: 7px;

    }


    .solex-brand-empty p {

        color: #888;

        font-size: 13px;

        margin: 0;

    }


    /* TABLET */

    @media (max-width: 1199px) {

        .brand-item {

            flex:
                0 0 calc(33.333% - 8px);

        }

    }


    /* MOBILE / TABLET */

    @media (max-width: 991px) {

        .brand-item {

            flex:
                0 0 calc(33.333% - 8px);

        }

    }


    /* MOBILE */
    @media (max-width: 575px) {
        .solex-brand-page {

            padding:
                30px 0 45px;

        }


        .solex-brand-container {

            padding:
                0 10px;

        }


        .solex-brand-heading {

            margin-bottom: 23px;

        }


        .solex-brand-title {

            font-size: 29px;

        }


        .solex-brand-subtitle {

            font-size: 13px;

        }


        .brand-track {

            gap: 10px;

        }


        .brand-item {

            flex:
                0 0 calc(50% - 5px);

        }


        .solex-brand-image-box {

            height: 165px;

        }


        .solex-brand-card .card-body {

            padding:
                13px;

        }


        .solex-brand-name {

            font-size: 15px;

            margin-bottom: 9px;

        }


        .solex-brand-text {

            font-size: 10px;

            margin-bottom: 10px;

        }


        .solex-brand-btn {

            padding:
                9px 7px !important;

            font-size: 10px !important;

        }


        .brand-arrow {

            width: 34px;

            height: 34px;

            font-size: 13px;

        }

    }
</style>



<!-- BRAND PAGE -->
<section class="solex-brand-page">
    <div class="solex-brand-container">
        <!-- HEADING -->
        <div
            class="solex-brand-heading">
            <div
                class="solex-brand-eyebrow">
                Trusted Names
            </div>
            <h1
                class="solex-brand-title">
                Shop By
                <span>Brand</span>
            </h1>
            <p
                class="solex-brand-subtitle">
                Explore footwear from trusted
                brands and discover the perfect
                style for every step.
            </p>
        </div>

        <?php if (
            count($brands) > 0
        ) { ?>
            <!-- BRAND SLIDER -->
            <div
                class="brand-slider"
                id="brandSlider">
                <!-- PREVIOUS -->
                <button
                    type="button"
                    class="
                        brand-arrow
                        brand-prev
                    "
                    id="brandPrev"
                    aria-label="Previous Brand">


                    <i
                        class="bi bi-chevron-left">
                    </i>


                </button>



                <!-- TRACK -->

                <div
                    class="brand-track"
                    id="brandTrack">


                    <?php foreach (
                        $brands as $b
                    ) { ?>


                        <div
                            class="brand-item">


                            <div
                                class="
                                    card
                                    solex-brand-card
                                ">


                                <?php

                                //    BRAND IMAGE

                                $brandImage =
                                    isset(
                                        $b['bpic']
                                    )
                                    ? trim(
                                        (string)
                                        $b['bpic']
                                    )
                                    : "";


                                $brandImagePath =
                                    "";


                                if (
                                    !empty($brandImage)
                                ) {

                                    $cleanImage =
                                        str_replace(
                                            "\\",
                                            "/",
                                            $brandImage
                                        );


                                    if (
                                        strpos(
                                            $cleanImage,
                                            "uploads/"
                                        ) === 0
                                    ) {

                                        $brandImagePath =
                                            $cleanImage;
                                    } else {

                                        $brandImagePath =
                                            "uploads/" .
                                            basename(
                                                $cleanImage
                                            );
                                    }
                                }

                                ?>



                                <!-- IMAGE -->
                                <div
                                    class="
                                        solex-brand-image-box
                                    ">


                                    <?php if (
                                        !empty($brandImagePath)
                                    ) { ?>


                                        <img
                                            src="<?php

                                                    echo htmlspecialchars(
                                                        $brandImagePath
                                                    );

                                                    ?>"
                                            class="
                                                solex-brand-image
                                            "
                                            alt="<?php

                                                    echo htmlspecialchars(
                                                        $b['bname']
                                                    );

                                                    ?>"
                                            loading="lazy"
                                            draggable="false"
                                            onerror="
                                                this.onerror=null;
                                                this.style.display='none';
                                                this.parentElement.innerHTML=
                                                '<div class=\'solex-brand-placeholder\'><i class=\'bi bi-tags\'></i></div>';
                                            ">


                                    <?php } else { ?>


                                        <div
                                            class="
                                                solex-brand-placeholder
                                            ">


                                            <i
                                                class="
                                                    bi
                                                    bi-tags
                                                ">
                                            </i>


                                        </div>


                                    <?php } ?>


                                </div>



                                <!-- BODY -->
                                <div
                                    class="card-body">


                                    <h2
                                        class="
                                            solex-brand-name
                                        ">


                                        <?php

                                        echo htmlspecialchars(
                                            $b['bname']
                                        );

                                        ?>


                                    </h2>



                                    <p
                                        class="
                                            solex-brand-text
                                        ">


                                        Discover premium
                                        <?php

                                        echo htmlspecialchars(
                                            strtolower(
                                                $b['bname']
                                            )
                                        );

                                        ?>


                                        footwear at SoleX.


                                    </p>



                                    <!-- EXPLORE -->
                                    <a
                                        href="product1.php?bid=<?php echo (int)$b['bid']; ?>"
                                        class="
                                            btn
                                            solex-brand-btn
                                        ">

                                        <i
                                            class="
                                                bi
                                                bi-bag-check
                                                me-2
                                            ">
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
                    class="
                        brand-arrow
                        brand-next
                    "
                    id="brandNext"
                    aria-label="Next Brand">


                    <i
                        class="bi bi-chevron-right">
                    </i>


                </button>


            </div>


        <?php } else { ?>


            <!-- EMPTY -->

            <div
                class="solex-brand-empty">


                <div
                    class="solex-brand-empty-icon">


                    <i
                        class="bi bi-tags">
                    </i>


                </div>


                <h3>

                    No Brands Found

                </h3>


                <p>

                    Brands will appear here
                    once they are added.

                </p>


            </div>


        <?php } ?>


    </div>


</section>



<script>
    /* =====================================================
   SOLEX BRAND INFINITE SLIDER
===================================================== */

    document.addEventListener(
        "DOMContentLoaded",
        function() {


            const slider =
                document.getElementById(
                    "brandSlider"
                );


            const track =
                document.getElementById(
                    "brandTrack"
                );


            const nextBtn =
                document.getElementById(
                    "brandNext"
                );


            const prevBtn =
                document.getElementById(
                    "brandPrev"
                );


            if (
                !slider ||
                !track ||
                !nextBtn ||
                !prevBtn
            ) {

                return;

            }


            const originalItems =
                Array.from(
                    track.children
                );


            const total =
                originalItems.length;


            let visible = 4;

            let index = 0;

            let itemWidth = 0;

            let autoTimer = null;

            let dragging = false;

            let startX = 0;

            let currentX = 0;

            let startPosition = 0;



            /* =================================================
               VISIBLE CARDS
            ================================================= */

            function getVisible() {


                if (
                    window.innerWidth <= 575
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


                const item =
                    track.querySelector(
                        ".brand-item"
                    );


                if (!item) {

                    return 0;

                }


                const gap =
                    parseFloat(
                        getComputedStyle(
                            track
                        ).gap
                    ) || 0;


                return (
                    item.offsetWidth +
                    gap
                );

            }



            /* =================================================
               SET POSITION
            ================================================= */

            function setPosition(
                animate = true
            ) {


                itemWidth =
                    getItemWidth();


                if (
                    itemWidth <= 0
                ) {

                    return;

                }


                track.style.transition =
                    animate ?
                    "transform .5s ease" :
                    "none";


                track.style.transform =
                    `translateX(-${index * itemWidth}px)`;

            }



            /* =================================================
               SETUP LOOP
            ================================================= */

            function setup() {


                visible =
                    getVisible();


                track.innerHTML =
                    "";


                /*
                 * If total brands are equal to
                 * or less than visible cards,
                 * there is nothing to loop.
                 */

                if (
                    total <= visible
                ) {


                    originalItems.forEach(
                        function(item) {

                            track.appendChild(
                                item.cloneNode(true)
                            );

                        }
                    );


                    index = 0;

                    setPosition(false);

                    return;

                }



                /* =============================================
                   CLONE LAST VISIBLE ITEMS
                ============================================== */

                for (
                    let i =
                        total - visible;

                    i < total;

                    i++
                ) {


                    track.appendChild(

                        originalItems[i]
                        .cloneNode(true)

                    );

                }



                /* =============================================
                   ORIGINAL ITEMS
                ============================================== */

                originalItems.forEach(
                    function(item) {

                        track.appendChild(
                            item.cloneNode(true)
                        );

                    }
                );



                /* =============================================
                   CLONE FIRST VISIBLE ITEMS
                ============================================== */

                for (
                    let i = 0;

                    i < visible;

                    i++
                ) {


                    track.appendChild(

                        originalItems[i]
                        .cloneNode(true)

                    );

                }


                index =
                    visible;


                itemWidth =
                    getItemWidth();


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
               INFINITE RESET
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


                    autoTimer =
                        setInterval(
                            function() {

                                next();

                            },
                            2500
                        );

                }

            }


            function stopAuto() {


                if (
                    autoTimer !== null
                ) {


                    clearInterval(
                        autoTimer
                    );


                    autoTimer =
                        null;

                }

            }



            /* =================================================
               BUTTONS
            ================================================= */

            nextBtn.addEventListener(
                "click",
                function() {


                    next();

                    startAuto();

                }
            );


            prevBtn.addEventListener(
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
                function(e) {


                    if (
                        total <= visible
                    ) {

                        return;

                    }


                    dragging = true;


                    startX =
                        e.clientX;


                    currentX =
                        e.clientX;


                    itemWidth =
                        getItemWidth();


                    startPosition =
                        index *
                        itemWidth;


                    stopAuto();


                    track.style.transition =
                        "none";


                    slider.classList.add(
                        "dragging"
                    );


                    e.preventDefault();

                }
            );



            document.addEventListener(
                "mousemove",
                function(e) {


                    if (
                        !dragging
                    ) {

                        return;

                    }


                    currentX =
                        e.clientX;


                    const diff =
                        currentX -
                        startX;


                    track.style.transform =
                        `translateX(-${startPosition - diff}px)`;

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


                    slider.classList.remove(
                        "dragging"
                    );


                    const diff =
                        currentX -
                        startX;


                    if (
                        diff < -50
                    ) {

                        index++;

                    } else if (
                        diff > 50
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
                function(e) {


                    if (
                        total <= visible
                    ) {

                        return;

                    }


                    dragging = true;


                    startX =
                        e.touches[0]
                        .clientX;


                    currentX =
                        startX;


                    itemWidth =
                        getItemWidth();


                    startPosition =
                        index *
                        itemWidth;


                    stopAuto();


                    track.style.transition =
                        "none";

                }, {
                    passive: true
                }
            );



            slider.addEventListener(
                "touchmove",
                function(e) {


                    if (
                        !dragging
                    ) {

                        return;

                    }


                    currentX =
                        e.touches[0]
                        .clientX;


                    const diff =
                        currentX -
                        startX;


                    track.style.transform =
                        `translateX(-${startPosition - diff}px)`;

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


                    const diff =
                        currentX -
                        startX;


                    if (
                        diff < -50
                    ) {

                        index++;

                    } else if (
                        diff > 50
                    ) {

                        index--;

                    }


                    setPosition(true);


                    startAuto();

                }
            );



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

                    if (
                        !dragging
                    ) {

                        startAuto();

                    }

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
                                startAuto();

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

        }
    );
</script>



<?php

include "footer.php";

?>