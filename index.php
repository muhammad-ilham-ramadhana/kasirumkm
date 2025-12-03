<?php
session_start();

// Check authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir UMKM</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2d6a4f;
            --secondary-color: #40916c;
            --accent-color: #52b788;
            --light-color: #d8f3dc;
            --lighter-color: #e9f5e9;
            --success-color: #95d5b2;
            --danger-color: #e63946;
            --warning-color: #ff9e00;
            --info-color: #4cc9f0;
            --dark-color: #1b4332;
            --darker-color: #081c15;
            --muted-color: #6c757d;
            --border-radius: 16px;
            --box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e9f5e9, #d8f3dc);
            color: var(--dark-color);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent-color);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--secondary-color);
        }

        /* Navbar Styles */
        .navbar {
            background: linear-gradient(135deg, var(--darker-color), var(--dark-color));
            color: white;
            padding: 15px 0;
            box-shadow: var(--box-shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-size: 1.6rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--light-color);
        }

        .navbar-brand i {
            font-size: 2rem;
            color: var(--success-color);
        }

        .navbar-menu {
            display: flex;
            list-style: none;
            gap: 8px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            padding: 12px 22px;
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: var(--transition);
        }

        .nav-link:hover::before {
            left: 100%;
        }

        .nav-link:hover {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .nav-link.active {
            color: white;
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            box-shadow: 0 4px 15px rgba(82, 183, 136, 0.3);
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .navbar-user span {
            font-weight: 500;
            color: var(--light-color);
        }

        .navbar-user i {
            color: var(--success-color);
        }

        .btn-logout {
            background: linear-gradient(135deg, var(--danger-color), #c9184a);
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(230, 57, 70, 0.2);
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(230, 57, 70, 0.3);
        }

        /* Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 25px;
        }

        /* Page Styles */
        .page {
            display: none;
            animation: fadeIn 0.5s ease-in-out;
        }

        .page.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Dashboard Styles */
        .dashboard-wrapper {
            padding: 20px 0;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            border-left: 5px solid var(--accent-color);
        }

        .greeting-title {
            font-size: 1.9rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
        }

        .greeting-subtitle {
            color: var(--muted-color);
            font-size: 1rem;
        }

        .date-display {
            display: flex;
            align-items: center;
            gap: 15px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 18px 22px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .date-display i {
            font-size: 1.8rem;
            color: var(--success-color);
        }

        .date-info {
            display: flex;
            flex-direction: column;
        }

        .current-date {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .current-time {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .dashboard-content {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .stat-card-modern {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border-top: 5px solid transparent;
        }

        .stat-card-modern::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, rgba(82, 183, 136, 0.1) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
        }

        .stat-card-modern:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        .revenue-card { border-top-color: var(--success-color); }
        .transaction-card { border-top-color: var(--info-color); }
        .product-card { border-top-color: var(--warning-color); }
        .customer-card { border-top-color: var(--danger-color); }

        .stat-card-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }

        .revenue-card .stat-card-icon { 
            background: linear-gradient(135deg, var(--light-color), var(--success-color)); 
            color: var(--primary-color);
        }
        .transaction-card .stat-card-icon { 
            background: linear-gradient(135deg, #e0f7fa, var(--info-color)); 
            color: #0277bd;
        }
        .product-card .stat-card-icon { 
            background: linear-gradient(135deg, #fff8e1, var(--warning-color)); 
            color: #e65100;
        }
        .customer-card .stat-card-icon { 
            background: linear-gradient(135deg, #ffebee, var(--danger-color)); 
            color: #b71c1c;
        }

        .stat-card-content {
            display: flex;
            flex-direction: column;
            gap: 8px;
            position: relative;
            z-index: 1;
        }

        .stat-card-label {
            color: var(--muted-color);
            font-size: 0.95rem;
            font-weight: 500;
        }

        .stat-card-value {
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--dark-color);
        }

        .stat-card-trend {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.85rem;
        }

        .stat-card-trend.positive { color: var(--success-color); }
        .stat-card-trend.negative { color: var(--danger-color); }
        .stat-card-trend.neutral { color: var(--muted-color); }

        .trend-icon {
            font-size: 1rem;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .dashboard-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            border-top: 5px solid var(--accent-color);
        }

        .card-header {
            padding: 22px 28px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to right, rgba(82, 183, 136, 0.05), transparent);
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--dark-color);
        }

        .card-badge {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            box-shadow: 0 4px 10px rgba(45, 106, 79, 0.2);
        }

        .chart-container {
            padding: 25px;
            height: 320px;
        }

        .transactions-list {
            padding: 20px 25px;
            max-height: 320px;
            overflow-y: auto;
        }

        .loading-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            color: var(--muted-color);
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            border-top-color: var(--accent-color);
            animation: spin 1s ease-in-out infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Content Wrapper */
        .content-wrapper {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
        }

        .page-header {
            background: linear-gradient(135deg, var(--darker-color), var(--dark-color));
            color: white;
            padding: 28px 35px;
            position: relative;
            overflow: hidden;
        }

        .page-header::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(82, 183, 136, 0.2) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
        }

        .page-header h2 {
            font-size: 1.9rem;
            font-weight: 700;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .page-header p {
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        /* Kasir Layout */
        .kasir-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 0;
            min-height: 650px;
        }

        .products-section {
            padding: 35px;
            border-right: 1px solid #eee;
            background-color: #fafafa;
        }

        .search-bar {
            margin-bottom: 25px;
            position: relative;
        }

        .search-bar input {
            width: 100%;
            padding: 15px 25px;
            border: 2px solid #eee;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background-color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .search-bar input:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 4px rgba(82, 183, 136, 0.1);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
            max-height: 520px;
            overflow-y: auto;
            padding-right: 15px;
        }

        .product-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            border: 2px solid transparent;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            position: relative;
            overflow: hidden;
        }

        .product-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            transform: scaleX(0);
            transition: var(--transition);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
        }

        .product-card:hover::after {
            transform: scaleX(1);
        }

        .product-card.selected {
            border-color: var(--accent-color);
            background-color: rgba(82, 183, 136, 0.05);
        }

        .product-image {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, var(--lighter-color), var(--light-color));
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            color: var(--primary-color);
            box-shadow: 0 8px 20px rgba(45, 106, 79, 0.1);
        }

        .product-name {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 1rem;
            color: var(--dark-color);
        }

        .product-price {
            color: var(--secondary-color);
            font-weight: 700;
            font-size: 1.1rem;
        }

        .product-stock {
            font-size: 0.85rem;
            color: var(--muted-color);
            margin-top: 8px;
        }

        .cart-section {
            padding: 35px;
            display: flex;
            flex-direction: column;
            background: linear-gradient(to bottom, #ffffff, #f9fbf9);
        }

        .customer-select {
            margin-bottom: 25px;
        }

        .customer-select label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark-color);
        }

        .customer-select select {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #eee;
            border-radius: var(--border-radius);
            font-size: 1rem;
            background-color: white;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .customer-select select:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 4px rgba(82, 183, 136, 0.1);
        }

        .cart-items {
            flex-grow: 1;
            margin-bottom: 25px;
            border: 2px solid #eee;
            border-radius: var(--border-radius);
            padding: 20px;
            min-height: 220px;
            max-height: 320px;
            overflow-y: auto;
            background-color: white;
        }

        .empty-cart {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: var(--muted-color);
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            position: relative;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-info {
            flex-grow: 1;
        }

        .cart-item-name {
            font-weight: 600;
            color: var(--dark-color);
        }

        .cart-item-price {
            color: var(--secondary-color);
            font-size: 0.95rem;
        }

        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 8px 0;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            background: linear-gradient(135deg, var(--light-color), var(--success-color));
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(45, 106, 79, 0.1);
        }

        .quantity-btn:hover {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            transform: scale(1.1);
        }

        .cart-item-actions {
            margin-left: 15px;
        }

        .btn-remove {
            background: none;
            border: none;
            color: var(--danger-color);
            cursor: pointer;
            font-size: 1.2rem;
            transition: var(--transition);
        }

        .btn-remove:hover {
            transform: scale(1.3);
        }

        .cart-summary {
            margin-bottom: 25px;
            padding: 20px;
            background: linear-gradient(135deg, var(--lighter-color), var(--light-color));
            border-radius: var(--border-radius);
            box-shadow: 0 4px 15px rgba(45, 106, 79, 0.08);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
        }

        .summary-row.total {
            font-weight: 700;
            font-size: 1.2rem;
            border-top: 2px dashed var(--accent-color);
            padding-top: 15px;
            margin-top: 10px;
            color: var(--primary-color);
        }

        .payment-section {
            margin-bottom: 20px;
        }

        .payment-section label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark-color);
        }

        .payment-section input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #eee;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background-color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .payment-section input:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 4px rgba(82, 183, 136, 0.1);
        }

        .change-display {
            background: linear-gradient(135deg, var(--light-color), var(--success-color));
            border-radius: var(--border-radius);
            padding: 18px 22px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 20px rgba(45, 106, 79, 0.15);
        }

        .change-display .label {
            font-weight: 600;
            color: var(--primary-color);
        }

        .change-display .amount {
            font-weight: 700;
            color: var(--darker-color);
            font-size: 1.2rem;
        }

        .btn {
            padding: 15px 25px;
            border: none;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            display: inline-block;
            font-size: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 8px 20px rgba(45, 106, 79, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(45, 106, 79, 0.3);
        }

        .btn-primary:disabled {
            background: #c1c1c1;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-block {
            display: block;
            width: 100%;
        }

        /* Form Section */
        .form-section {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            margin-bottom: 35px;
            box-shadow: var(--box-shadow);
            border-left: 5px solid var(--accent-color);
        }

        .form-section h3 {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 25px;
            color: var(--dark-color);
            padding-bottom: 12px;
            border-bottom: 2px solid var(--light-color);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark-color);
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            padding: 15px 20px;
            border: 2px solid #eee;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            font-family: 'Poppins', sans-serif;
            background-color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 4px rgba(82, 183, 136, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        /* Table Container */
        .table-container {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
        }

        .table-header {
            padding: 22px 28px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            background: linear-gradient(to right, rgba(82, 183, 136, 0.05), transparent);
        }

        .table-header h3 {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--dark-color);
        }

        .table-controls {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .table-controls input {
            padding: 10px 18px;
            border: 2px solid #eee;
            border-radius: var(--border-radius);
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .table-controls input:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 4px rgba(82, 183, 136, 0.1);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th,
        .data-table td {
            padding: 18px 22px;
            text-align: left;
        }

        .data-table th {
            background-color: var(--lighter-color);
            font-weight: 600;
            color: var(--dark-color);
            border-bottom: 2px solid var(--light-color);
        }

        .data-table tr {
            border-bottom: 1px solid #eee;
            transition: var(--transition);
        }

        .data-table tbody tr:hover {
            background-color: rgba(82, 183, 136, 0.05);
        }

        .data-table .text-center {
            text-align: center;
        }

        .stock-status {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }

        .stock-high {
            background: linear-gradient(135deg, var(--light-color), var(--success-color));
            color: var(--primary-color);
        }

        .stock-medium {
            background: linear-gradient(135deg, #fff8e1, var(--warning-color));
            color: #e65100;
        }

        .stock-low {
            background: linear-gradient(135deg, #ffebee, var(--danger-color));
            color: #b71c1c;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-size: 1.1rem;
        }

        .btn-edit {
            background: linear-gradient(135deg, #e0f7fa, var(--info-color));
            color: #0277bd;
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, var(--info-color), #0288d1);
            color: white;
            transform: scale(1.1);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ffebee, var(--danger-color));
            color: #b71c1c;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, var(--danger-color), #c9184a);
            color: white;
            transform: scale(1.1);
        }

        .btn-view {
            background: linear-gradient(135deg, var(--lighter-color), var(--accent-color));
            color: var(--primary-color);
        }

        .btn-view:hover {
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
            color: white;
            transform: scale(1.1);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .kasir-layout {
                grid-template-columns: 1fr;
            }
            
            .products-section {
                border-right: none;
                border-bottom: 1px solid #eee;
            }
        }

        @media (max-width: 768px) {
            .navbar-container {
                flex-direction: column;
                gap: 15px;
            }
            
            .navbar-menu {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .dashboard-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .table-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .table-controls {
                width: 100%;
                justify-content: space-between;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 15px;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            }
            
            .page-header {
                padding: 20px 25px;
            }
            
            .page-header h2 {
                font-size: 1.6rem;
            }
            
            .form-section,
            .products-section,
            .cart-section {
                padding: 20px;
            }
            
            .data-table th,
            .data-table td {
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <i class="bi bi-cart3"></i> Aplikasi Kasir
            </div>
            <ul class="navbar-menu">
                <li><a href="#" class="nav-link active" data-page="dashboard">Dashboard</a></li>
                <li><a href="#" class="nav-link" data-page="kasir">Kasir</a></li>
                <li><a href="#" class="nav-link" data-page="stok">Stok Barang</a></li>
                <li><a href="#" class="nav-link" data-page="pelanggan">Pelanggan</a></li>
                <li><a href="#" class="nav-link" data-page="riwayat">Riwayat</a></li>
            </ul>
            <div class="navbar-user">
                <span><i class="bi bi-person-fill"></i> <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="login.php?logout=1" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <!-- ==========================================
             HALAMAN DASHBOARD
             ========================================== -->
        <div id="dashboardPage" class="page active">
            <div class="dashboard-wrapper">
                <!-- Header dengan Greeting -->
                <div class="dashboard-header">
                    <div class="greeting-section">
                        <h1 class="greeting-title">Dashboard Overview</h1>
                        <p class="greeting-subtitle">Selamat datang kembali, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</p>
                    </div>
                    <div class="date-display">
                        <i class="bi bi-calendar3"></i>
                        <div class="date-info">
                            <div class="current-date" id="currentDate"></div>
                            <div class="current-time" id="currentTime"></div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-content">
                    <!-- Stats Cards dengan Design Baru -->
                    <div class="stats-container">
                        <div class="stat-card-modern revenue-card">
                            <div class="stat-card-icon">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.65 1.87 1.96 0 2.4-.98 2.4-1.59 0-.83-.44-1.61-2.67-2.14-2.48-.6-4.18-1.62-4.18-3.67 0-1.72 1.39-2.84 3.11-3.21V4h2.67v1.95c1.86.45 2.79 1.86 2.85 3.39H14.3c-.05-1.11-.64-1.87-2.22-1.87-1.5 0-2.4.68-2.4 1.64 0 .84.65 1.39 2.67 1.91s4.18 1.39 4.18 3.91c-.01 1.83-1.38 2.83-3.12 3.16z" fill="currentColor"/>
                                </svg>
                            </div>
                            <div class="stat-card-content">
                                <div class="stat-card-label">Pendapatan Hari Ini</div>
                                <div class="stat-card-value" id="revenueToday">Rp 0</div>
                                <div class="stat-card-trend positive">
                                    <span class="trend-icon">↑</span>
                                    <span class="trend-text">Revenue dari transaksi hari ini</span>
                                </div>
                            </div>
                        </div>

                        <div class="stat-card-modern transaction-card">
                            <div class="stat-card-icon">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
                                    <path d="M3 13h2v-2H3v2zm0 4h2v-2H3v2zm0-8h2V7H3v2zm4 4h14v-2H7v2zm0 4h14v-2H7v2zM7 7v2h14V7H7z" fill="currentColor"/>
                                </svg>
                            </div>
                            <div class="stat-card-content">
                                <div class="stat-card-label">Transaksi Hari Ini</div>
                                <div class="stat-card-value" id="transactionCount">0</div>
                                <div class="stat-card-trend neutral">
                                    <span class="trend-icon">●</span>
                                    <span class="trend-text">Total transaksi selesai</span>
                                </div>
                            </div>
                        </div>

                        <div class="stat-card-modern product-card">
                            <div class="stat-card-icon">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
                                    <path d="M20 2H4c-1 0-2 .9-2 2v3.01c0 .72.43 1.34 1 1.69V20c0 1.1 1.1 2 2 2h14c.9 0 2-.9 2-2V8.7c.57-.35 1-.97 1-1.69V4c0-1.1-1-2-2-2zm-5 12H9v-2h6v2zm5-7H4V4h16v3z" fill="currentColor"/>
                                </svg>
                            </div>
                            <div class="stat-card-content">
                                <div class="stat-card-label">Total Produk</div>
                                <div class="stat-card-value" id="productCount">0</div>
                                <div class="stat-card-trend neutral">
                                    <span class="trend-icon">●</span>
                                    <span class="trend-text">Produk dalam database</span>
                                </div>
                            </div>
                        </div>

                        <div class="stat-card-modern customer-card">
                            <div class="stat-card-icon">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
                                    <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" fill="currentColor"/>
                                </svg>
                            </div>
                            <div class="stat-card-content">
                                <div class="stat-card-label">Total Pelanggan</div>
                                <div class="stat-card-value" id="customerCount">0</div>
                                <div class="stat-card-trend neutral">
                                    <span class="trend-icon">●</span>
                                    <span class="trend-text">Pelanggan terdaftar</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart dan Transactions dalam 2 Kolom -->
                    <div class="dashboard-grid">
                        <!-- Chart Section -->
                        <div class="dashboard-card chart-card">
                            <div class="card-header">
                                <h3 class="card-title">Penjualan 7 Hari Terakhir</h3>
                                <div class="card-badge">Grafik</div>
                            </div>
                            <div class="chart-container">
                                <canvas id="salesChart"></canvas>
                            </div>
                        </div>

                        <!-- Recent Transactions -->
                        <div class="dashboard-card transactions-card">
                            <div class="card-header">
                                <h3 class="card-title">Transaksi Terbaru</h3>
                                <div class="card-badge">Hari Ini</div>
                            </div>
                            <div class="transactions-list" id="recentTransactionsList">
                                <div class="loading-state">
                                    <div class="loading-spinner"></div>
                                    <p>Memuat data...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ==========================================
             HALAMAN KASIR
             ========================================== -->
        <div id="kasirPage" class="page">
            <div class="content-wrapper">
                <div class="page-header">
                    <h2>Point of Sale</h2>
                    <p>Pilih produk dan lakukan transaksi penjualan</p>
                </div>
                
                <div class="kasir-layout">
                    <!-- Products Section -->
                    <div class="products-section">
                        <div class="search-bar">
                            <input type="text" id="searchProduct" placeholder=" Cari produk...">
                        </div>
                        <div class="products-grid" id="productsGrid">
                            <!-- Products akan dimuat di sini -->
                        </div>
                    </div>

                    <!-- Cart Section -->
                    <div class="cart-section">
                        <div class="customer-select">
                            <label>Pilih Pelanggan:</label>
                            <select id="customerSelect">
                                <option value="1">Pelanggan Umum</option>
                            </select>
                        </div>

                        <div class="cart-items" id="cartItems">
                            <div class="empty-cart">
                                <div style="font-size: 3em;"><i class="bi bi-cart2"></i></div>
                                <p>Keranjang Kosong</p>
                            </div>
                        </div>

                        <div class="cart-summary">
                            <div class="summary-row">
                                <span>Total Items:</span>
                                <span id="totalItems">0</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total:</span>
                                <span id="totalPrice">Rp 0</span>
                            </div>
                        </div>

                        <div class="payment-section">
                            <label>Jumlah Bayar:</label>
                            <input type="number" id="paymentAmount" placeholder="0" min="0">
                        </div>

                        <div class="change-display" id="changeDisplay" style="display: none;">
                            <div class="label">Kembalian:</div>
                            <div class="amount" id="changeAmount">Rp 0</div>
                        </div>

                        <button class="btn btn-primary btn-block" id="btnCheckout" disabled>
                            Bayar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             HALAMAN MANAJEMEN STOK
             ========================================== -->
        <div id="stokPage" class="page">
            <div class="content-wrapper">
                <div class="page-header">
                    <h2>Manajemen Stok</h2>
                    <p>Kelola data produk dan stok barang</p>
                </div>
                
                <div style="padding: 30px;">
                    <!-- Form Tambah Produk -->
                    <div class="form-section">
                        <h3>Tambah Produk Baru</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nama Produk *</label>
                                <input type="text" id="namaProduk" placeholder="Masukkan nama produk">
                            </div>
                            <div class="form-group">
                                <label>Harga *</label>
                                <input type="number" id="hargaProduk" placeholder="0" min="0">
                            </div>
                            <div class="form-group">
                                <label>Stok Awal *</label>
                                <input type="number" id="stokProduk" placeholder="0" min="0">
                            </div>
                            <div class="form-group">
                                <label>Kategori</label>
                                <input type="text" id="kategoriProduk" placeholder="Contoh: Minuman, Makanan">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea id="deskripsiProduk" placeholder="Deskripsi produk (opsional)"></textarea>
                        </div>
                        <button class="btn btn-primary" id="btnAddProduct">Tambah Produk</button>
                    </div>

                    <!-- Daftar Produk -->
                    <div class="table-container">
                        <div class="table-header">
                            <h3>Daftar Produk</h3>
                            <div class="table-controls">
                                <input type="text" id="searchProductTable" placeholder="Cari produk...">
                            </div>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Harga</th>
                                    <th>Stok Saat Ini</th>
                                    <th>Status Stok</th>
                                    <th>Kategori</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="productTableBody">
                                <tr><td colspan="6" class="text-center">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             HALAMAN MANAJEMEN PELANGGAN
             ========================================== -->
        <div id="pelangganPage" class="page">
            <div class="content-wrapper">
                <div class="page-header">
                    <h2>Manajemen Pelanggan</h2>
                    <p>Kelola data pelanggan</p>
                </div>
                
                <div style="padding: 30px;">
                    <!-- Form Tambah Pelanggan -->
                    <div class="form-section">
                        <h3>Tambah Pelanggan Baru</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nama Pelanggan *</label>
                                <input type="text" id="namaPelanggan" placeholder="Masukkan nama pelanggan">
                            </div>
                            <div class="form-group">
                                <label>Nomor Telepon</label>
                                <input type="text" id="noTelepon" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea id="alamatPelanggan" placeholder="Alamat lengkap (opsional)"></textarea>
                        </div>
                        <button class="btn btn-primary" id="btnAddCustomer">Tambah Pelanggan</button>
                    </div>

                    <!-- Daftar Pelanggan -->
                    <div class="table-container">
                        <div class="table-header">
                            <h3>Daftar Pelanggan</h3>
                            <div class="table-controls">
                                <input type="text" id="searchCustomerTable" placeholder=" Cari pelanggan...">
                            </div>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Nama Pelanggan</th>
                                    <th>Nomor Telepon</th>
                                    <th>Alamat</th>
                                    <th>Terdaftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="customerTableBody">
                                <tr><td colspan="5" class="text-center">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             HALAMAN RIWAYAT TRANSAKSI
             ========================================== -->
        <div id="riwayatPage" class="page">
            <div class="content-wrapper">
                <div class="page-header">
                    <h2>Riwayat Transaksi</h2>
                    <p>Riwayat transaksi penjualan</p>
                </div>
                
                <div style="padding: 30px;">
                    <div class="table-container">
                        <div class="table-header">
                            <h3>Riwayat Transaksi Penjualan</h3>
                            <div class="table-controls">
                                <input type="date" id="filterDate">
                                <button class="btn btn-sm btn-primary" onclick="filterByDate()">Filter</button>
                            </div>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>No. Nota</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="salesHistoryBody">
                                <tr><td colspan="5" class="text-center">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Receipt Print Template (Hidden) -->
    <div id="receiptTemplate" style="display: none;">
        <!-- Template will be populated by JavaScript -->
    </div>

    <!-- JavaScript Files -->
    <script src="app.js"></script>
    <script src="stok-manager.js"></script>
    <script src="customer-manager.js"></script>
    <script src="dashboard.js"></script>
    <script src="receipt.js"></script>
</body>
</html>