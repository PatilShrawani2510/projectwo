<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="dash.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
</head>
<body>
    <?php
include 'db_connection.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phonenum = mysqli_real_escape_string($conn, $_POST['phone']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);

    $sql = "INSERT INTO contacts (name, email, phone, company) VALUES ('$name', '$email', '$phonenum', '$company')";

    if (mysqli_query($conn, $sql)) {
        echo "";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>

<div class="container">

    <!-- LEFT SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">NS</div>
        <div class="user">Nick Shchadov<br><small>Kuji Podcast</small></div>
        <button class="add-btn">+</button>

        <nav class="nav">
            <a href="#" class="nav-item"><span>Inbox</span></a>
            <a href="#" class="nav-item"><span>Alerts</span><span class="badge">2</span></a>
            <a href="#" class="nav-item active"><span>Overview</span></a>
            <a href="#" class="nav-item"><span>Podcasts</span></a>
            <a href="#" class="nav-item"><span>Episodes</span></a>
            <a href="#" class="nav-item"><span>Media</span></a>
            <a href="#" class="nav-item"><span>Materials</span></a>
            <a href="#" class="nav-item"><span>Contacts</span></a>
            <a href="#" class="nav-item"><span>Analytics</span></a>
            <a href="#" class="nav-item"><span>Subscribers</span><span class="badge">34</span></a>
            <a href="#" class="nav-item"><span>Channels</span></a>
            <a href="#" class="nav-item"><span>Integrations</span></a>
            <a href="#" class="nav-item"><span>Reports</span></a>
        </nav>

        <div class="footer">
            <span>PodCaster</span><br>
            <small>Ver. 0.2.34</small>
        </div>
    </aside>

    <!-- MAIN CONTENT GRID -->
    <main class="main-grid">

        <!-- TOP STATS ROW -->
        <div class="stat-card new-subs">
            <div class="label">New Subscribers</div>
            <div class="value">5,097</div>
            <div class="change red">-13.45%</div>
        </div>
        <div class="stat-card streams">
            <div class="label">Streams</div>
            <div class="value">47,403</div>
            <div class="change red">-112.45%</div>
        </div>
        <div class="stat-card engagement">
            <div class="label">Engagement Rate</div>
            <div class="value">25.81</div>
            <div class="change green">+62.52%</div>
        </div>
        <div class="stat-card watch-time">
            <div class="label">Avg. watch time</div>
            <div class="value">45.4 min</div>
            <div class="change red">-4.46%</div>
        </div>

        <!-- AUDIENCE CHART -->
        <div class="chart-card audience">
            <div class="chart-header">
                <div class="title">Audience</div>
                <div class="subtitle">301,097 <small>+58.31% for 7 last days</small></div>
            </div>
            <div class="bar-chart">
                <div class="bar" style="height:40%"></div>
                <div class="bar" style="height:55%"></div>
                <div class="bar" style="height:65%"></div>
                <div class="bar" style="height:70%"></div>
                <div class="bar" style="height:80%"></div>
                <div class="bar" style="height:90%"></div>
                <div class="bar" style="height:95%"></div>
            </div>
            <div class="chart-labels">
                <span>Dec-21</span><span>Dec-22</span><span>Dec-23</span><span>Dec-24</span><span>Dec-25</span><span>Dec-26</span><span>Dec-27</span>
            </div>
        </div>

        <!-- SATISFACTION GAUGE -->
        <div class="gauge-card">
            <div class="gauge-title">Audience satisfaction</div>
            <div class="gauge">
                <div class="gauge-fill" style="transform: rotate(0.76turn);"></div>
                <div class="gauge-center">76.7%</div>
            </div>
            <div class="gauge-footer">
                <span>05</span> Based on likes / dislikes <span>100%</span>
            </div>
        </div>

        <!-- WEBINAR CARD -->
        <div class="webinar-card">
            <div class="webinar-title">Webinars</div>
            <div class="webinar-text">Learn how you can earn more then 20% each month!</div>
            <div class="webinar-link">Join our webinar and learn how to increase income 20%+ your monthly income!</div>
            <button class="webinar-btn">Learn more</button>
        </div>

        <!-- POPULAR EPISODES -->
        <div class="episodes-card">
            <div class="episodes-header">
                <div class="title">Popular episodes</div>
                <a href="#" class="see-all">See all</a>
            </div>
            <div class="episode">
                <span class="rank">1</span>
                <div class="info">
                    <div class="name">Kuji Podcast 33: Live</div>
                    <div class="guest">Guest: Nurlan Saburov</div>
                </div>
                <div class="views">1.59M</div>
                <span class="live">Live</span>
            </div>
            <div class="episode">
                <span class="rank">2</span>
                <div class="info">
                    <div class="name">Kuji Podcast 20: Live</div>
                    <div class="guest">Guest: Nurlan Saburov</div>
                </div>
                <div class="views">1.54M</div>
                <span class="live">Live</span>
            </div>
            <div class="episode">
                <span class="rank">3</span>
                <div class="info">
                    <div class="name">Kuji Podcast 24: Live</div>
                    <div class="guest">Guest: Nurlan Saburov</div>
                </div>
                <div class="views">1.04M</div>
                <span class="live">Live</span>
            </div>
        </div>

    </main>
</div>
</body>
</html>