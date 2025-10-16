<!-- Summary Cards -->
      <div class="row g-3 mb-4">
        <div class="col-md-3">
          <div class="card p-3">
            <h6>Total Users</h6>
            <h3>2,540</h3>
            <p class="text-success">↑ 8% since last week</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3">
            <h6>Sales</h6>
            <h3>$7,840</h3>
            <p class="text-success">↑ 15% growth</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3">
            <h6>New Orders</h6>
            <h3>148</h3>
            <p class="text-danger">↓ 4% from last week</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3">
            <h6>Visitors</h6>
            <h3>3,920</h3>
            <p class="text-success">↑ 12% this month</p>
          </div>
        </div>
      </div>

      <!-- Charts Section -->
      <div class="row g-3">
        <div class="col-md-6">
          <div class="card p-3">
            <h6>Sales Overview</h6>
            <div class="chart-container">
              <canvas id="salesChart"></canvas>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card p-3">
            <h6>Users Growth</h6>
            <div class="chart-container">
              <canvas id="usersChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Table -->
      <div class="card mt-4 p-3">
        <h6>Recent Orders</h6>
        <table class="table table-dark table-striped mt-3">
          <thead>
            <tr>
              <th>#</th>
              <th>Customer</th>
              <th>Product</th>
              <th>Amount</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>John Doe</td>
              <td>Headphones</td>
              <td>$120</td>
              <td><span class="badge bg-success">Delivered</span></td>
            </tr>
            <tr>
              <td>2</td>
              <td>Mary Jane</td>
              <td>Smart Watch</td>
              <td>$180</td>
              <td><span class="badge bg-warning">Pending</span></td>
            </tr>
            <tr>
              <td>3</td>
              <td>Michael</td>
              <td>Keyboard</td>
              <td>$90</td>
              <td><span class="badge bg-danger">Cancelled</span></td>
            </tr>
          </tbody>
        </table>
      </div>
