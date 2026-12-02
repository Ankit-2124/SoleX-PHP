<?php
include('admin_header.php');
include 'connect1.php';

$query = "SELECT * FROM tbl_user";
$res_user = mysqli_query($con, $query);
$count_user = mysqli_num_rows($res_user);


$query = "SELECT * FROM tbl_category";
$res_category = mysqli_query($con, $query);
$count_category = mysqli_num_rows($res_category);


$query = "SELECT * FROM tbl_product";
$res_product = mysqli_query($con, $query);
$count_product = mysqli_num_rows($res_product);

$query = "SELECT * FROM tbl_brand";
$res_brand = mysqli_query($con, $query);
$count_brand = mysqli_num_rows($res_brand);


$query = "SELECT * FROM tbl_order";
$res_order = mysqli_query($con, $query);
$count_order = mysqli_num_rows($res_order);


// ==============================
// TOTAL REVENUE
// ==============================

$revenue_query = "
    SELECT IFNULL(SUM(total_amount), 0) AS total_revenue
    FROM tbl_order
    WHERE status != 2
";

$res_revenue = mysqli_query($con, $revenue_query);

if ($res_revenue) {
    $row_revenue = mysqli_fetch_assoc($res_revenue);
    $total_revenue = (float)$row_revenue['total_revenue'];
} else {
    $total_revenue = 0;
}


// MONTHLY SALES PERFORMANCE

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
        $monthly_sales[$month_no] = (float)$row['total_sales'];
    }
}

$max_sales = max($monthly_sales);

if ($max_sales <= 0) {
    $max_sales = 1;
}

?>

<section class="row g-3 mt-1" aria-label="Dashboard metrics">
    <div class="col-12 col-sm-6 col-xl-3">
        <article class="metric-card metric-primary">
            <div class="metric-top">
                <span class="metric-label">Revenue</span>
                <span class="metric-icon"><i class="bi bi-currency-rupee" aria-hidden="true"></i></span>
            </div>
            <div class="metric-value">₹<?php echo number_format($total_revenue, 2); ?> </div>
            <div class="metric-meta">
                <span class="text-success">+12.5%</span>
                <span>from last month</span>
            </div>
        </article>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <article class="metric-card metric-success">
            <div class="metric-top">
                <span class="metric-label">Orders</span>
                <span class="metric-icon"><i class="bi bi-bag-check" aria-hidden="true"></i></span>
            </div>
            <div class="metric-value"><?php echo $count_order ?></div>
            <div class="metric-meta">
                <span class="text-success">+8.2%</span>
                <span>new orders</span>
            </div>
        </article>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <article class="metric-card metric-warning">
            <div class="metric-top">
                <span class="metric-label">Customers</span>
                <span class="metric-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
            </div>
            <div class="metric-value"><?php echo $count_user ?></div>
            <div class="metric-meta">
                <span class="text-success">+5.1%</span>
                <span>active users</span>
            </div>
        </article>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <article class="metric-card metric-warning">
            <div class="metric-top">
                <span class="metric-label">Category </span>
                <span class="metric-icon"><i class="bi bi-stack"></i></span>
            </div>
            <div class="metric-value"><?php echo $count_category ?></div>
            <div class="metric-meta">
                <span class="text-success">+5.1%</span>
                <span>active users</span>
            </div>
        </article>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <article class="metric-card metric-danger">
            <div class="metric-top">
                <span class="metric-label">Product </span>
                <span class="metric-icon"><i class="bi bi-box"></i></span>
            </div>
            <div class="metric-value"><?php echo $count_product ?></div>
            <div class="metric-meta">
                <span class="text-danger">3 urgent</span>
                <span>need review</span>
            </div>
        </article>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <article class="metric-card metric-warning">
            <div class="metric-top">
                <span class="metric-label">Brands </span>
                <span class="metric-icon"><i class="fa-brands fa-xbox"></i></span>
            </div>
            <div class="metric-value"><?php echo $count_brand ?></div>
            <div class="metric-meta">
                <span class="text-success">+5.1%</span>
                <span>active Brands </span>
            </div>
        </article>
    </div>
</section>
<section class="row g-3 mt-1">
    <div class="col-12">
        <div class="panel" style="padding: 1.5rem; border-radius: 12px; background: #ffffff; border: 1px solid var(--admin-border);">
            <!-- Panel Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 38px; height: 38px; border-radius: 8px; background: rgba(37, 99, 235, 0.1); display: inline-flex; align-items: center; justify-content: center;">
                        <i class="bi bi-bar-chart-fill" style="color: #2563eb; font-size: 1.15rem;"></i>
                    </div>
                    <div>
                        <h2 class="h5 mb-0 fw-bold" style="color: #0f172a; font-size: 1.15rem;">Sales Performance</h2>
                        <p class="text-muted mb-0" style="font-size: 0.85rem;">Monthly revenue compared with operational targets.</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 8px; font-weight: 500; font-size: 0.84rem; color: #475569; padding: 6px 14px; background: #f8fafc;">
                            This Month
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><a class="dropdown-item active" href="#">This Month</a></li>
                            <li><a class="dropdown-item" href="#">Last Month</a></li>
                            <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                    </div>
                    <a class="btn btn-sm btn-outline-primary" href="charts.php" style="border: 1.5px solid #2563eb; color: #2563eb; border-radius: 8px; font-weight: 600; font-size: 0.84rem; padding: 6px 16px; background: transparent; text-decoration: none; transition: all 0.2s ease;">
                        View Details
                    </a>
                </div>
            </div>

            <!-- Panel Body: Chart + Summary Column -->
            <div class="row g-4 align-items-center">
                <!-- SVG Area/Line Chart -->
                <div class="col-12 col-lg-9">
                    <div class="chart-container" style="position: relative; width: 100%; min-height: 220px;">
                        <svg viewBox="0 0 760 230" class="sales-chart-svg w-100 h-auto" style="overflow: visible; display: block;" preserveAspectRatio="xMidYMid meet">
                            <defs>
                                <linearGradient id="salesGradBlue" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#2563eb" stop-opacity="0.35" />
                                    <stop offset="45%" stop-color="#3b82f6" stop-opacity="0.18" />
                                    <stop offset="85%" stop-color="#60a5fa" stop-opacity="0.04" />
                                    <stop offset="100%" stop-color="#93c5fd" stop-opacity="0.00" />
                                </linearGradient>
                            </defs>

                            <!-- Y-Axis Labels -->
                            <text x="42" y="34" text-anchor="end" fill="#94a3b8" font-size="11.5" font-weight="500">40K</text>
                            <text x="42" y="72" text-anchor="end" fill="#94a3b8" font-size="11.5" font-weight="500">30K</text>
                            <text x="42" y="110" text-anchor="end" fill="#94a3b8" font-size="11.5" font-weight="500">20K</text>
                            <text x="42" y="148" text-anchor="end" fill="#94a3b8" font-size="11.5" font-weight="500">10K</text>
                            <text x="42" y="186" text-anchor="end" fill="#94a3b8" font-size="11.5" font-weight="500">0</text>

                            <!-- Vertical Y-Axis Line -->
                            <line x1="52" y1="20" x2="52" y2="185" stroke="#e2e8f0" stroke-width="1" />

                            <!-- Horizontal Grid Lines -->
                            <line x1="52" y1="30" x2="740" y2="30" stroke="#f1f5f9" stroke-width="1" stroke-dasharray="3 3" />
                            <line x1="52" y1="68" x2="740" y2="68" stroke="#f1f5f9" stroke-width="1" stroke-dasharray="3 3" />
                            <line x1="52" y1="106" x2="740" y2="106" stroke="#f1f5f9" stroke-width="1" stroke-dasharray="3 3" />
                            <line x1="52" y1="144" x2="740" y2="144" stroke="#f1f5f9" stroke-width="1" stroke-dasharray="3 3" />
                            <line x1="52" y1="182" x2="740" y2="182" stroke="#f1f5f9" stroke-width="1" />

                            <!-- Area Gradient Fill -->
                            <path d="M 55 182 
                                     L 55 162 
                                     L 101 150 
                                     L 146 147 
                                     L 192 138 
                                     L 226 114 
                                     L 271 129 
                                     L 317 116 
                                     L 363 114 
                                     L 408 121 
                                     L 453 98 
                                     L 499 102 
                                     L 544 116 
                                     L 567 100 
                                     L 590 79 
                                     L 613 53 
                                     L 647 61 
                                     L 670 68 
                                     L 704 38 
                                     L 727 50 
                                     L 738 24 
                                     L 738 182 Z" 
                                  fill="url(#salesGradBlue)" />

                            <!-- Stroke Line -->
                            <path d="M 55 162 
                                     L 101 150 
                                     L 146 147 
                                     L 192 138 
                                     L 226 114 
                                     L 271 129 
                                     L 317 116 
                                     L 363 114 
                                     L 408 121 
                                     L 453 98 
                                     L 499 102 
                                     L 544 116 
                                     L 567 100 
                                     L 590 79 
                                     L 613 53 
                                     L 647 61 
                                     L 670 68 
                                     L 704 38 
                                     L 727 50 
                                     L 738 24" 
                                  fill="none" 
                                  stroke="#2563eb" 
                                  stroke-width="2.5" 
                                  stroke-linecap="round" 
                                  stroke-linejoin="round" />

                            <!-- Data Points (Circles) with Native Tooltips -->
                            <circle cx="55" cy="162" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 1: ₹5,200</title></circle>
                            <circle cx="101" cy="150" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 3: ₹8,500</title></circle>
                            <circle cx="146" cy="147" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 5: ₹9,200</title></circle>
                            <circle cx="192" cy="138" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 7: ₹11,500</title></circle>
                            <circle cx="226" cy="114" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 9: ₹17,800</title></circle>
                            <circle cx="271" cy="129" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 11: ₹14,000</title></circle>
                            <circle cx="317" cy="116" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 13: ₹17,400</title></circle>
                            <circle cx="363" cy="114" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 15: ₹17,800</title></circle>
                            <circle cx="408" cy="121" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 17: ₹16,000</title></circle>
                            <circle cx="453" cy="98" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 19: ₹22,000</title></circle>
                            <circle cx="499" cy="102" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 21: ₹21,000</title></circle>
                            <circle cx="544" cy="116" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 23: ₹17,500</title></circle>
                            <circle cx="567" cy="100" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 24: ₹21,500</title></circle>
                            <circle cx="590" cy="79" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 25: ₹27,000</title></circle>
                            <circle cx="613" cy="53" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 26: ₹34,000</title></circle>
                            <circle cx="647" cy="61" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 27: ₹31,800</title></circle>
                            <circle cx="670" cy="68" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 28: ₹30,000</title></circle>
                            <circle cx="704" cy="38" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 29: ₹38,000</title></circle>
                            <circle cx="727" cy="50" r="3.8" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 30: ₹34,800</title></circle>
                            <circle cx="738" cy="24" r="4.2" fill="#2563eb" stroke="#ffffff" stroke-width="2" style="cursor:pointer;"><title>Day 31: ₹41,600</title></circle>

                            <!-- X-Axis Labels -->
                            <text x="55" y="206" text-anchor="middle" fill="#94a3b8" font-size="11.5" font-weight="500">1</text>
                            <text x="146" y="206" text-anchor="middle" fill="#94a3b8" font-size="11.5" font-weight="500">5</text>
                            <text x="260" y="206" text-anchor="middle" fill="#94a3b8" font-size="11.5" font-weight="500">10</text>
                            <text x="374" y="206" text-anchor="middle" fill="#94a3b8" font-size="11.5" font-weight="500">15</text>
                            <text x="487" y="206" text-anchor="middle" fill="#94a3b8" font-size="11.5" font-weight="500">20</text>
                            <text x="601" y="206" text-anchor="middle" fill="#94a3b8" font-size="11.5" font-weight="500">25</text>
                            <text x="715" y="206" text-anchor="middle" fill="#94a3b8" font-size="11.5" font-weight="500">30</text>
                        </svg>
                    </div>
                </div>

                <!-- Right Side Summary Box -->
                <div class="col-12 col-lg-3">
                    <div class="p-3" style="background: #f8fafc; border: 1px solid #f1f5f9; border-radius: 12px;">
                        <div class="d-flex align-items-center">
                            <div style="width: 48px; height: 48px; min-width: 48px; border-radius: 50%; background: rgba(37, 99, 235, 0.12); display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-bar-chart-fill" style="color: #2563eb; font-size: 1.3rem;"></i>
                            </div>
                            <div class="ms-3">
                                <div style="font-size: 0.84rem; color: #64748b; font-weight: 500;">Total Revenue</div>
                                <div style="font-size: 1.45rem; font-weight: 800; color: #0f172a; line-height: 1.2;">₹<?php echo number_format($total_revenue, 2); ?></div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div style="color: #10b981; font-weight: 700; font-size: 0.95rem; display: flex; align-items: center; gap: 4px;">
                                <i class="bi bi-arrow-up-right" style="font-weight: 800;"></i> +12.5%
                            </div>
                            <div style="color: #94a3b8; font-size: 0.8rem; margin-top: 2px;">from last month</div>
                        </div>

                        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 1.25rem 0 0 0;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include('admin_footer.php');
?>