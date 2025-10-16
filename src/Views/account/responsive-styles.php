<!-- Mobile responsive styles for account pages -->
<style>
    /* Common mobile responsiveness for all account pages */
    @media (max-width: 768px) {
        /* Account sidebar */
        .account-sidebar {
            width: 100%;
            margin-bottom: 20px;
        }
        
        .account-menu {
            display: flex;
            overflow-x: auto;
            padding-bottom: 10px;
            margin-bottom: 20px;
            -webkit-overflow-scrolling: touch;
        }
        
        .account-menu::-webkit-scrollbar {
            height: 4px;
        }
        
        .account-menu::-webkit-scrollbar-thumb {
            background-color: rgba(0,0,0,0.2);
            border-radius: 4px;
        }
        
        .account-menu-item {
            flex: 0 0 auto;
            margin-right: 10px;
            white-space: nowrap;
        }
        
        /* Account content area */
        .account-content {
            width: 100%;
            padding: 15px;
        }
        
        /* Card layouts */
        .card {
            margin-bottom: 15px;
        }
        
        .card-header {
            padding: 12px 15px;
        }
        
        .card-body {
            padding: 15px;
        }
        
        /* Tables */
        .table-responsive {
            border: 0;
            padding: 0;
        }
        
        .table-responsive table {
            display: block;
            width: 100%;
        }
        
        .table-responsive thead {
            display: none; /* Hide table headers on mobile */
        }
        
        .table-responsive tbody {
            display: block;
            width: 100%;
        }
        
        .table-responsive tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .table-responsive td {
            display: block;
            text-align: right;
            padding: 8px 0;
            border: none;
            position: relative;
        }
        
        .table-responsive td:before {
            content: attr(data-label);
            float: left;
            font-weight: bold;
            color: #555;
        }
        
        /* Forms */
        .form-row {
            flex-direction: column;
        }
        
        .form-group {
            width: 100% !important;
            margin-right: 0;
        }
        
        .form-control {
            font-size: 16px; /* Prevents iOS zoom on focus */
            padding: 12px;
        }
        
        /* Buttons */
        .btn-row {
            flex-direction: column;
        }
        
        .btn-row .btn {
            width: 100%;
            margin-bottom: 10px;
            margin-right: 0;
        }
        
        /* Order cards */
        .order-card {
            padding: 15px;
        }
        
        /* Address cards */
        .address-card {
            width: 100%;
            margin-right: 0;
            margin-bottom: 15px;
        }
        
        /* Profile info */
        .profile-info .row {
            flex-direction: column;
        }
        
        .profile-avatar {
            margin: 0 auto 20px;
        }
        
        /* Tabs */
        .nav-tabs {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            margin-bottom: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .nav-tabs .nav-item {
            flex: 0 0 auto;
        }
        
        .nav-tabs .nav-link {
            padding: 8px 12px;
            font-size: 14px;
        }
        
        /* Modals */
        .modal-content {
            width: 95%;
            margin: 0 auto;
        }
        
        .modal-body {
            padding: 15px;
        }
        
        .modal-footer {
            padding: 10px 15px;
        }
    }
</style>