<?php
  if (!isset($currentPage)) $currentPage = '';
?>
<nav class="side-nav" id="sideNav">
    <a class="nav-link <?php echo $currentPage == 'dashboard' ? 'active' : ''; ?>" href='../pages/index.php'><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a class="nav-link <?php echo $currentPage == 'ppmp' ? 'active' : ''; ?>" href='../pages/ppmp.php'><i class="fas fa-clipboard-list"></i> Project Procurement Management Plan</a>
    <a class="nav-link <?php echo $currentPage == 'pr' ? 'active' : ''; ?>" href='../pages/pr.php'><i class="fas fa-file-alt"></i> Purchase Request</a>
    <a class="nav-link <?php echo $currentPage == 'po' ? 'active' : ''; ?>" href='../pages/po.php'><i class="fas fa-file-invoice-dollar"></i> Purchase Order</a>
    <a class="nav-link <?php echo $currentPage == 'rq' ? 'active' : ''; ?>" href='../pages/rq.php'><i class="fas fa-file-signature"></i> Request for Quotation</a>
    <a class="nav-link <?php echo $currentPage == 'aoc' ? 'active' : ''; ?>" href='../pages/aoc.php'><i class="fas fa-table"></i> Abstract of Canvass</a>
    <a class="nav-link <?php echo $currentPage == 'bac' ? 'active' : ''; ?>" href='../pages/bac.php'><i class="fas fa-gavel"></i> BAC Resolution</a>
</nav>
