<?php
include('admin_header.php');
include('connect1.php');


// ========================================
// MONTHLY SALES DATA
// ========================================

$monthly_sales = array_fill(1, 12, 0);

$sales_query = "
    SELECT 
        MONTH(order_date) AS month_no,
        SUM(total_amount) AS total_sales
    FROM tbl_order
    WHERE status != 2
    GROUP BY MONTH(order_date)
    ORDER BY month_no
";

$res_sales = mysqli_query($con, $sales_query);

if ($res_sales) {

    while ($row = mysqli_fetch_assoc($res_sales)) {

        $month_no = (int)$row['month_no'];

        if ($month_no >= 1 && $month_no <= 12) {
            $monthly_sales[$month_no] = (float)$row['total_sales'];
        }
    }
}


// ========================================
// TOTAL SALES
// ========================================

$total_sales = array_sum($monthly_sales);


// ========================================
// HIGHEST MONTHLY SALES
// ========================================

$max_sales = max($monthly_sales);

if ($max_sales <= 0) {
    $max_sales = 1;
}


// ========================================
// MONTH NAMES
// ========================================

$months = [
    1  => 'Jan',
    2  => 'Feb',
    3  => 'Mar',
    4  => 'Apr',
    5  => 'May',
    6  => 'Jun',
    7  => 'Jul',
    8  => 'Aug',
    9  => 'Sep',
    10 => 'Oct',
    11 => 'Nov',
    12 => 'Dec'
];

?>

<div class="container-fluid py-4">

    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="h3 mb-1">
                Sales Charts
            </h1>

            <p class="text-muted mb-0">
                Monthly sales performance from orders.
            </p>
        </div>

        <a href="admin_home.php" class="btn btn-light">
            <i class="bi bi-arrow-left"></i>
            Back
        </a>

    </div>


    <!-- TOTAL SALES -->

    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="metric-card metric-primary">

                <div class="metric-top">

                    <span class="metric-label">
                        Total Revenue
                    </span>

                    <span class="metric-icon">
                        <i class="bi bi-currency-rupee"></i>
                    </span>

                </div>

                <div class="metric-value">

                    ₹<?php echo number_format($total_sales, 2); ?>

                </div>

                <div class="metric-meta">

                    <span>
                        From all orders
                    </span>

                </div>

            </div>

        </div>

    </div>


    <!-- SALES PERFORMANCE -->

    <section class="row g-3">

        <div class="col-12">

            <div class="panel">

                <div class="panel-header">

                    <div>

                        <h2 class="h5 mb-1 section-title">

                            <i class="bi bi-graph-up-arrow"
                                aria-hidden="true"></i>

                            <span>
                                Sales Performance
                            </span>

                        </h2>

                        <p class="text-muted mb-0">
                            Monthly revenue from orders.
                        </p>

                    </div>

                </div>


                <!-- EXISTING GRAPH STYLE -->

                <div class="chart-bars"
                    aria-label="Sales performance chart">

                    <?php foreach ($months as $month_no => $month_name): ?>

                        <?php

                        $sales = $monthly_sales[$month_no];

                        /*
                         * Calculate bar height according
                         * to highest monthly sales.
                         */

                        $height = ($sales / $max_sales) * 100;

                        if ($height < 5 && $sales > 0) {
                            $height = 5;
                        }

                        ?>

                        <div class="chart-column"
                            style="height: <?php echo $height; ?>%;"
                            title="<?php echo $month_name; ?> - ₹<?php echo number_format($sales, 2); ?>">

                            <span></span>

                            <small>
                                <?php echo $month_name; ?>
                            </small>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </section>


    <!-- MONTHLY SALES TABLE -->

    <section class="row g-3 mt-1">

        <div class="col-12">

            <div class="panel">

                <div class="panel-header">

                    <div>

                        <h2 class="h5 mb-1 section-title">

                            <i class="bi bi-table"></i>

                            <span>
                                Monthly Sales
                            </span>

                        </h2>

                    </div>

                </div>


                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead>

                            <tr>
                                <th>Month</th>
                                <th>Sales</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($months as $month_no => $month_name): ?>

                                <tr>

                                    <td>
                                        <?php echo $month_name; ?>
                                    </td>

                                    <td>
                                        ₹<?php echo number_format(
                                                $monthly_sales[$month_no],
                                                2
                                            ); ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>

</div>


<?php
include('admin_footer.php');
?>