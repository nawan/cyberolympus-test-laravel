@extends('layouts.app')

@section('title', 'Business Reports')

@section('styles')
    <style>
        /* Existing styles from reports/index.blade.php */
        .container { max-width: 1200px; margin: auto; }
        h1, h2 { text-align: center; }
        .report-section {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        /* Table styles moved to app.blade.php for consistency */
        /* th, td { ... } */
        /* th { ... } */

        /* Pagination styles - IMPROVED */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center; /* Vertically align items */
            margin-top: 20px;
            flex-wrap: wrap; /* Allow pagination items to wrap to next line on small screens */
            gap: 5px; /* Space between buttons */
        }
        .pagination button {
            margin: 0; /* Reset margin from previous style */
            padding: 8px 12px;
            border: 1px solid #ccc;
            background-color: #f0f0f0;
            cursor: pointer;
            border-radius: 4px;
            min-width: 40px; /* Ensure buttons have a minimum width */
            text-align: center;
            box-sizing: border-box; /* Include padding and border in the element's total width and height */
            transition: all 0.2s ease-in-out; /* Smooth transitions for hover/active */
        }
        .pagination button:hover {
            background-color: #e0e0e0;
            border-color: #999;
        }
        .pagination button.active {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
            font-weight: bold;
        }
        .pagination button:disabled {
            background-color: #e9ecef;
            color: #6c757d;
            cursor: not-allowed;
            border-color: #dee2e6;
        }

        .filter-group {
            display: flex;
            flex-wrap: wrap; /* Allow wrapping on smaller screens */
            gap: 10px;
            margin-bottom: 15px;
            align-items: flex-end;
        }
        .filter-group input, .filter-group button {
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        .filter-group button {
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }

        /* Styles for section headers and content (accordion-like) */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            background-color: #e2e2e2;
            padding: 10px 20px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 1.2em;
        }
        .section-header:hover {
            background-color: #dcdcdc;
        }
        .section-content {
            padding: 15px;
            border: 1px solid #e2e2e2;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none; /* Initially hidden */
        }
        .section-content.active {
            display: block; /* Show when active */
        }

        /* Styles for the detail view within sections */
        #order-detail-content p {
            margin-bottom: 5px;
        }
        #order-detail-content strong {
            display: inline-block;
            width: 150px; /* Align labels */
        }
        #order-detail-content ul {
            list-style-type: disc;
            margin-left: 20px;
            padding-left: 0;
        }
        #order-detail-content ul li {
            margin-bottom: 3px;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <h1>Business Reports</h1>

        <!-- Order Detail Section (New) -->
        <div class="section-header" id="order-detail-header" style="display: none;">
            <h2>Order Details</h2>
            <button id="toggle-order-detail-btn" class="form-group button">-</button>
        </div>
        <div class="section-content" id="order-detail-section-content">
            <div id="order-detail-content">
                <!-- Order detail will be loaded here -->
            </div>
            <button type="button" id="close-order-detail-btn" class="form-group button">Close Detail</button>
        </div>

        <div class="report-section">
            <h2>Top 10 Products Sold</h2>
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Total Quantity Sold</th>
                    </tr>
                </thead>
                <tbody id="top-products-list">
                    <!-- Data will be loaded here -->
                </tbody>
            </table>
        </div>

        <div class="report-section">
            <h2>Top 10 Customers by Purchase</h2>
            <table>
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Total Purchase Amount</th>
                    </tr>
                </thead>
                <tbody id="top-customers-list">
                    <!-- Data will be loaded here -->
                </tbody>
            </table>
        </div>

        <div class="report-section">
            <h2>Top 10 Agents by Customer Acquisition</h2>
            <table>
                <thead>
                    <tr>
                        <th>Agent Store Name</th>
                        <th>Total Customers Acquired</th>
                    </tr>
                </thead>
                <tbody id="top-agents-list">
                    <!-- Data will be loaded here -->
                </tbody>
            </table>
        </div>

        <div class="report-section">
            <h2>Order List</h2>
            <div class="filter-group">
                <input type="text" id="order-search-input" placeholder="Search by Invoice ID, Customer Name...">
                <label for="order-start-date">Delivery Start Date:</label>
                <input type="date" id="order-start-date">
                <label for="order-end-date">Delivery End Date:</label>
                <input type="date" id="order-end-date">
                <button id="order-filter-btn">Filter Orders</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Invoice ID</th>
                        <th>Customer Name</th>
                        <th>Total Price</th>
                        <th>Delivery Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="order-list">
                    <!-- Order data will be loaded here -->
                </tbody>
            </table>
            <div id="order-pagination-links" class="pagination">
                <!-- Order pagination links will be loaded here -->
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // --- UI Toggle Functions for Order Detail ---
            function showOrderDetailSection() {
                // Hide other report sections for clarity if needed
                $('.report-section').not($('#order-detail-section-content').parent()).slideUp(); // Hide all report sections except the one containing detail

                $('#order-detail-header').show();
                $('#order-detail-section-content').slideDown();
                $('#order-detail-section-content').addClass('active');
                $('#toggle-order-detail-btn').text('-');
                $('html, body').animate({ scrollTop: $('#order-detail-header').offset().top - 20 }, 'slow');
            }

            function hideOrderDetailSection() {
                $('#order-detail-section-content').slideUp();
                $('#order-detail-section-content').removeClass('active');
                $('#order-detail-header').hide();
                $('#toggle-order-detail-btn').text('+');
                $('#order-detail-content').empty();
                $('.report-section').slideDown(); // Show all report sections again
            }

            // Event Listeners for Order Detail UI Toggles
            $('#toggle-order-detail-btn').on('click', function() {
                if ($('#order-detail-section-content').hasClass('active')) {
                    hideOrderDetailSection();
                } else {
                    // This button should ideally only show/hide detail when detail content is already loaded.
                    // Clicking "Detail" from list will load and then show.
                    // This toggle is for an already-shown detail.
                    showOrderDetailSection();
                }
            });

            $('#close-order-detail-btn').on('click', function() {
                hideOrderDetailSection();
            });


            // Fetch Top 10 Products
            $.ajax({
                url: "{{ route('reports.topProducts') }}",
                method: 'GET',
                success: function(response) {
                    $('#top-products-list').empty();
                    if (response.length > 0) {
                        response.forEach(function(item) {
                            $('#top-products-list').append(`
                                <tr>
                                    <td>${item.product ? item.product.product_name : 'N/A'}</td>
                                    <td>${item.total_qty_sold}</td>
                                </tr>
                            `);
                        });
                    } else {
                        $('#top-products-list').append(`<tr><td colspan="2">No data available.</td></tr>`);
                    }
                }
            });

            // Fetch Top 10 Customers
            $.ajax({
                url: "{{ route('reports.topCustomers') }}",
                method: 'GET',
                success: function(response) {
                    $('#top-customers-list').empty();
                    if (response.length > 0) {
                        response.forEach(function(item) {
                            $('#top-customers-list').append(`
                                <tr>
                                    <td>${item.customer && item.customer.user ? item.customer.user.first_name + ' ' + (item.customer.user.last_name || '') : 'N/A'}</td>
                                    <td>${parseFloat(item.total_purchase).toFixed(2)}</td>
                                </tr>
                            `);
                        });
                    } else {
                        $('#top-customers-list').append(`<tr><td colspan="2">No data available.</td></tr>`);
                    }
                }
            });

            // Fetch Top 10 Agents
            $.ajax({
                url: "{{ route('reports.topAgents') }}",
                method: 'GET',
                success: function(response) {
                    $('#top-agents-list').empty();
                    if (response.length > 0) {
                        response.forEach(function(item) {
                            $('#top-agents-list').append(`
                                <tr>
                                    <td>${item.store_name}</td>
                                    <td>${item.total_customers_acquired}</td>
                                </tr>
                            `);
                        });
                    } else {
                        $('#top-agents-list').append(`<tr><td colspan="2">No data available.</td></tr>`);
                    }
                }
            });

            let currentOrderPage = 1;
            let currentOrderSearch = '';
            let currentOrderStartDate = '';
            let currentOrderEndDate = '';

            function fetchOrders(page = 1, search = '', startDate = '', endDate = '') {
                currentOrderPage = page;
                currentOrderSearch = search;
                currentOrderStartDate = startDate;
                currentOrderEndDate = endDate;

                $.ajax({
                    url: "{{ route('reports.orders.list') }}",
                    method: 'GET',
                    data: { page: page, search: search, start_date: startDate, end_date: endDate },
                    success: function(response) {
                        $('#order-list').empty();
                        if (response.data.length > 0) {
                            response.data.forEach(function(order) {
                                let customerName = order.customer && order.customer.user ? order.customer.user.first_name + ' ' + (order.customer.user.last_name || '') : 'N/A';
                                let deliveryDate = order.delivery_date ? new Date(order.delivery_date).toLocaleDateString() : 'N/A';
                                $('#order-list').append(`
                                    <tr>
                                        <td>${order.invoice_id}</td>
                                        <td>${customerName}</td>
                                        <td>${parseFloat(order.payment_final).toFixed(2)}</td>
                                        <td>${deliveryDate}</td>
                                        <td>${order.status || 'N/A'}</td>
                                        <td><button onclick="viewOrderDetail(${order.id})">Detail</button></td>
                                    </tr>
                                `);
                            });
                        } else {
                            $('#order-list').append(`<tr><td colspan="6">No orders found.</td></tr>`);
                        }
                        renderOrderPagination(response);
                    },
                    error: function(xhr) {
                        alert('Error loading orders: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.responseText));
                    }
                });
            }

            function renderOrderPagination(response) {
                $('#order-pagination-links').empty();
                // Previous Button
                if (response.current_page > 1) {
                    $('#order-pagination-links').append(`<button data-page="${response.current_page - 1}">Previous</button>`);
                } else {
                    $('#order-pagination-links').append(`<button disabled>Previous</button>`);
                }

                // Page Numbers
                // Calculate a reasonable range of pages to display around the current page
                const totalPages = response.last_page;
                const currentPage = response.current_page;
                const pagesToShow = 5; // Number of page buttons to show (e.g., current, 2 before, 2 after)
                let startPage = Math.max(1, currentPage - Math.floor(pagesToShow / 2));
                let endPage = Math.min(totalPages, startPage + pagesToShow - 1);

                // Adjust startPage if endPage hit the limit
                if (endPage - startPage + 1 < pagesToShow) {
                    startPage = Math.max(1, endPage - pagesToShow + 1);
                }

                if (startPage > 1) {
                    $('#order-pagination-links').append(`<button data-page="1">1</button>`);
                    if (startPage > 2) {
                        $('#order-pagination-links').append(`<span>...</span>`);
                    }
                }

                for (let i = startPage; i <= endPage; i++) {
                    $('#order-pagination-links').append(`<button data-page="${i}" class="${i === currentPage ? 'active' : ''}">${i}</button>`);
                }

                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) {
                        $('#order-pagination-links').append(`<span>...</span>`);
                    }
                    $('#order-pagination-links').append(`<button data-page="${totalPages}">${totalPages}</button>`);
                }

                // Next Button
                if (response.current_page < response.last_page) {
                    $('#order-pagination-links').append(`<button data-page="${response.current_page + 1}">Next</button>`);
                } else {
                    $('#order-pagination-links').append(`<button disabled>Next</button>`);
                }
            }

            $('#order-pagination-links').on('click', 'button', function() {
                const page = $(this).data('page');
                if (page && !$(this).is(':disabled')) {
                    fetchOrders(page, currentOrderSearch, currentOrderStartDate, currentOrderEndDate);
                }
            });

            $('#order-filter-btn').on('click', function() {
                const search = $('#order-search-input').val();
                const startDate = $('#order-start-date').val();
                const endDate = $('#order-end-date').val();
                fetchOrders(1, search, startDate, endDate);
            });

            // Initial load of orders
            fetchOrders();

            // Function to view Order Detail (now uses accordion)
            window.viewOrderDetail = function(id) {
                $.ajax({
                    url: `/reports/orders/${id}`,
                    method: 'GET',
                    success: function(order) {
                        let customerName = order.customer && order.customer.user ? order.customer.user.first_name + ' ' + (order.customer.user.last_name || '') : 'N/A';
                        let deliveryDate = order.delivery_date ? new Date(order.delivery_date).toLocaleDateString() : 'N/A';

                        let detailHtml = `
                            <p><strong>Invoice ID:</strong> ${order.invoice_id}</p>
                            <p><strong>Customer Name:</strong> ${customerName}</p>
                            <p><strong>Total Payment:</strong> ${parseFloat(order.payment_final).toFixed(2)}</p>
                            <p><strong>Delivery Date:</strong> ${deliveryDate}</p>
                            <p><strong>Status:</strong> ${order.status || 'N/A'}</p>
                            <h3>Products:</h3>
                            <ul>
                        `;
                        if (order.order_details && order.order_details.length > 0) {
                            order.order_details.forEach(function(detail) {
                                detailHtml += `<li>${detail.product ? detail.product.product_name : 'N/A'} (Qty: ${detail.qty}, Price: ${parseFloat(detail.price).toFixed(2)})</li>`;
                            });
                        } else {
                            detailHtml += `<li>No products found for this order.</li>`;
                        }
                        detailHtml += `</ul>`;

                        $('#order-detail-content').html(detailHtml);
                        showOrderDetailSection(); // Show the detail section
                    },
                    error: function(xhr) {
                        alert('Error fetching order details: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.responseText));
                    }
                });
            };
        });
    </script>
@endsection