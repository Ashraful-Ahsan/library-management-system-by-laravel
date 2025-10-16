    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dark Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    />

    <!-- Font Awesome -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />

    <style>
      body {
        background-color: #121212;
        color: #f1f1f1;
      }

      .sidebar {
        height: 100vh;
        width: 250px;
        background-color: #1f1f1f;
        position: fixed;
        top: 0;
        left: 0;
        overflow-y: auto;
        padding-top: 20px;
      }

      .sidebar a {
        color: #ddd;
        padding: 12px 20px;
        text-decoration: none;
        display: block;
        transition: 0.3s;
      }

      .sidebar a:hover {
        background-color: #333;
        color: #fff;
      }

      .sidebar .active {
        background-color: #007bff;
        color: #fff;
      }

      .content {
        margin-left: 250px;
        padding: 30px;
      }

      .card {
        background-color: #1f1f1f;
        border: none;
        border-radius: 10px;
        color: #fff;
      }

      .navbar {
        background-color: #1f1f1f !important;
        border-bottom: 1px solid #333;
      }

      footer {
        background-color: #1f1f1f;
        text-align: center;
        padding: 15px 0;
        border-top: 1px solid #333;
        color: #aaa;
      }

      .chart-container {
        position: relative;
        height: 300px;
      }
    </style>
