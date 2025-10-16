<footer class="mt-4">
        <p>© 2025 DarkAdmin Dashboard | Designed by Ahsan</p>
      </footer>
    </div>

    <!-- JS Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
      // Sales Chart
      const salesCtx = document.getElementById("salesChart");
      new Chart(salesCtx, {
        type: "line",
        data: {
          labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
          datasets: [
            {
              label: "Sales ($)",
              data: [1200, 1400, 1300, 1500, 1800, 1600, 2000],
              borderColor: "#007bff",
              tension: 0.3,
              fill: true,
              backgroundColor: "rgba(0,123,255,0.1)",
            },
          ],
        },
        options: {
          plugins: { legend: { labels: { color: "#fff" } } },
          scales: {
            x: { ticks: { color: "#ccc" } },
            y: { ticks: { color: "#ccc" } },
          },
        },
      });

      // Users Chart
      const usersCtx = document.getElementById("usersChart");
      new Chart(usersCtx, {
        type: "bar",
        data: {
          labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
          datasets: [
            {
              label: "New Users",
              data: [400, 550, 700, 800, 650, 900],
              backgroundColor: "#0d6efd",
            },
          ],
        },
        options: {
          plugins: { legend: { labels: { color: "#fff" } } },
          scales: {
            x: { ticks: { color: "#ccc" } },
            y: { ticks: { color: "#ccc" } },
          },
        },
      });
    </script>
