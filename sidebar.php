<nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="home.php">
              <i class="menu-icon"><img src="icon/home.svg" height="20" width="20" /></i>
			  
			 
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <i class=" menu-icon"><img src="icon/plant.svg" height="20" width="20" /></i>
              <span class="menu-title">Plants</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="add_plant.php">Add Plants</a></li>
                <li class="nav-item"> <a class="nav-link" href="view_plant.php">View Plant</a></li>
                
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#form-elements" aria-expanded="false" aria-controls="form-elements">
              <i class=" menu-icon"><img src="icon/stock.svg" /></i>
              <span class="menu-title">Stock</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="form-elements">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"><a class="nav-link" href="view_stock.php">View Stock</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#charts" aria-expanded="false" aria-controls="charts">
              <i class=" menu-icon"><img src="icon/report1.svg" height="20" width="20"/></i>
              <span class="menu-title">Report </span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="charts">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="daily_report.php">Today Reports</a></li>
				 <li class="nav-item"> <a class="nav-link" href="all_report.php">All Reports</a></li>
              </ul>
            </div>
          </li>
		  <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#error" aria-expanded="false" aria-controls="error">
              <i class="menu-icon"><img src="icon/bill.svg" height="20" width="20" /></i>
              <span class="menu-title">Invoice</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="error">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="create_invoice.php"> Create Invoice </a></li>
                <li class="nav-item"> <a class="nav-link" href="invoices.php"> View Invoice </a></li>
              </ul>
            </div>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="contect_us.php">
               <i class=" menu-icon"><img src="icon/contect.svg"  height="20px" width="20px"/></i>
              <span class="menu-title">Contect Us</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout.php">
               <i class=" menu-icon"> <img src="icon/logout-41.svg" height="20" width="20" /></i>
              <span class="menu-title">Log Out</span>
            </a>
          </li>
		  
        </ul>
      </nav>