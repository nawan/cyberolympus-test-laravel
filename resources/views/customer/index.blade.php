@extends('layouts.app')

@section('title', 'Customer Management')

@section('styles')
    <style>
        /* Existing styles from customer/index.blade.php */
        .container { max-width: 1200px; margin: auto; }
        h1, h2 { text-align: center; }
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

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group textarea,
        .form-group input[type="number"],
        .form-group input[type="date"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box; /* Include padding in width */
        }
        .form-group button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .form-group button:hover {
            background-color: #0056b3;
        }

        .search-filters {
            display: flex;
            flex-wrap: wrap; /* Allow wrapping on smaller screens */
            gap: 10px;
            margin-bottom: 20px;
            align-items: flex-end;
        }
        .search-filters input {
            flex: 1;
            min-width: 150px; /* Ensure inputs don't get too small */
        }
        .search-filters button {
            padding: 8px 15px;
        }
        .alert-message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            color: white;
            font-weight: bold;
        }
        .alert-success { background-color: #28a745; }
        .alert-danger { background-color: #dc3545; }

        /* Styles for the detail view */
        #customer-detail-content p {
            margin-bottom: 5px;
        }
        #customer-detail-content strong {
            display: inline-block;
            width: 150px; /* Align labels */
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <h1>Customer Management</h1>

        <div class="alert-message" id="response-message" style="display: none;"></div>

        <!-- Add/Edit Customer Section -->
        <div class="section-header" id="form-header">
            <h2><span id="form-title">Add New Customer</span></h2>
            <button id="toggle-form-btn" class="form-group button">+</button>
        </div>
        <div class="section-content" id="form-section-content">
            <form id="customer-form">
                @csrf
                <input type="hidden" id="customer-id" name="id">
                <div class="form-group">
                    <label for="first_name">First Name:</label>
                    <input type="text" id="first_name" name="first_name" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name:</label>
                    <input type="text" id="last_name" name="last_name">
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group" id="password-group">
                    <label for="password">Password (only for new customer):</label>
                    <input type="password" id="password" name="password">
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number:</label>
                    <input type="text" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="address">Address:</label>
                    <textarea id="address" name="address" required></textarea>
                </div>
                <div class="form-group">
                    <label for="kelurahan">Kelurahan:</label>
                    <input type="text" id="kelurahan" name="kelurahan">
                </div>
                <div class="form-group">
                    <label for="kecamatan">Kecamatan:</label>
                    <input type="text" id="kecamatan" name="kecamatan">
                </div>
                <div class="form-group">
                    <label for="kota">Kota:</label>
                    <input type="text" id="kota" name="kota">
                </div>
                <div class="form-group">
                    <label for="provinsi">Provinsi:</label>
                    <input type="text" id="provinsi" name="provinsi">
                </div>
                <div class="form-group">
                    <label for="kode_pos">Kode Pos:</label>
                    <input type="text" id="kode_pos" name="kode_pos">
                </div>
                <div class="form-group">
                    <label for="latitude">Latitude:</label>
                    <input type="text" id="latitude" name="latitude">
                </div>
                <div class="form-group">
                    <label for="longitude">Longitude:</label>
                    <input type="text" id="longitude" name="longitude">
                </div>
                <div class="form-group">
                    <label for="no_rekening">No Rekening:</label>
                    <input type="text" id="no_rekening" name="no_rekening">
                </div>
                <div class="form-group">
                    <label for="buku_rekening">Buku Rekening:</label>
                    <input type="text" id="buku_rekening" name="buku_rekening">
                </div>
                <div class="form-group">
                    <label for="referral_id">Referral ID:</label>
                    <input type="text" id="referral_id" name="referral_id">
                </div>
                <div class="form-group">
                    <label for="point">Point:</label>
                    <input type="number" id="point" name="point">
                </div>
                <div class="form-group">
                    <label for="default_address">Default Address:</label>
                    <input type="number" id="default_address" name="default_address">
                </div>

                <div class="form-group">
                    <button type="submit" id="submit-btn">Add Customer</button>
                    <button type="button" id="cancel-form-btn">Cancel</button>
                </div>
            </form>
        </div>

        <!-- Customer Detail Section -->
        <div class="section-header" id="detail-header" style="display: none;">
            <h2>Customer Details</h2>
            <button id="toggle-detail-btn" class="form-group button">-</button>
        </div>
        <div class="section-content" id="detail-section-content">
            <div id="customer-detail-content">
                <!-- Customer detail will be loaded here -->
            </div>
            <button type="button" id="close-detail-btn" class="form-group button">Close Detail</button>
        </div>


        <!-- Customer List Section -->
        <div class="section-header">
            <h2>Customer List</h2>
        </div>
        <div class="section-content active"> <!-- List is always visible -->
            <div class="search-filters">
                <input type="text" id="search-input" placeholder="Search by Name, Address, Phone...">
                <label for="start_date">Registration Start Date:</label>
                <input type="date" id="start_date">
                <label for="end_date">Registration End Date:</label>
                <input type="date" id="end_date">
                <button id="filter-btn">Filter</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Registration Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="customer-list">
                    <!-- Customer data will be loaded here by jQuery -->
                </tbody>
            </table>
            <div id="pagination-links" class="pagination">
                <!-- Pagination links will be loaded here by jQuery -->
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let currentPage = 1;
            let currentSearch = '';
            let currentStartDate = '';
            let currentEndDate = '';

            // --- UI Toggle Functions ---
            function showForm() {
                $('#detail-section-content').slideUp(); // Hide detail if open
                $('#detail-header').hide();
                $('#form-section-content').slideDown();
                $('#form-section-content').addClass('active');
                $('#toggle-form-btn').text('-');
                $('html, body').animate({ scrollTop: $('#form-header').offset().top - 20 }, 'slow');
            }

            function hideForm() {
                $('#form-section-content').slideUp();
                $('#form-section-content').removeClass('active');
                $('#toggle-form-btn').text('+');
                // Reset form and title
                $('#customer-form')[0].reset();
                $('#customer-id').val('');
                $('#form-title').text('Add New Customer');
                $('#submit-btn').text('Add Customer');
                $('#password-group').show();
                $('#password').attr('required', true);
            }

            function showDetail() {
                $('#form-section-content').slideUp(); // Hide form if open
                $('#form-section-content').removeClass('active');
                $('#form-header h2 #form-title').text('Add New Customer'); // Reset form title in case it was 'Update'
                $('#toggle-form-btn').text('+');
                $('#password-group').show();
                $('#password').attr('required', true); // Ensure password field is ready for new customer

                $('#detail-header').show();
                $('#detail-section-content').slideDown();
                $('#detail-section-content').addClass('active');
                $('#toggle-detail-btn').text('-');
                $('html, body').animate({ scrollTop: $('#detail-header').offset().top - 20 }, 'slow');
            }

            function hideDetail() {
                $('#detail-section-content').slideUp();
                $('#detail-section-content').removeClass('active');
                $('#detail-header').hide();
                $('#toggle-detail-btn').text('+');
                $('#customer-detail-content').empty();
            }

            // --- Event Listeners for UI Toggles ---
            $('#toggle-form-btn').on('click', function() {
                if ($('#form-section-content').hasClass('active')) {
                    hideForm();
                } else {
                    hideDetail(); // Close detail if open
                    showForm();
                }
            });

            $('#cancel-form-btn').on('click', function() {
                hideForm();
            });

            $('#toggle-detail-btn').on('click', function() {
                if ($('#detail-section-content').hasClass('active')) {
                    hideDetail();
                } else {
                    // This button should ideally only show/hide detail when detail content is already loaded.
                    // Clicking "Detail" from list will load and then show.
                    // This toggle is for an already-shown detail.
                    showDetail();
                }
            });

            $('#close-detail-btn').on('click', function() {
                hideDetail();
            });


            // --- Customer Data Fetching & Rendering ---
            function fetchCustomers(page = 1, search = '', startDate = '', endDate = '') {
                currentPage = page;
                currentSearch = search;
                currentStartDate = startDate;
                currentEndDate = endDate;

                $.ajax({
                    url: "{{ route('api.customers.index') }}",
                    method: 'GET',
                    data: { page: page, search: search, start_date: startDate, end_date: endDate },
                    success: function(response) {
                        $('#customer-list').empty();
                        if (response.data.length > 0) {
                            response.data.forEach(function(customer) {
                                let registrationDate = customer.user ? new Date(customer.user.created_at).toLocaleDateString() : 'N/A';
                                $('#customer-list').append(`
                                    <tr>
                                        <td>${customer.id}</td>
                                        <td>${customer.user ? customer.user.first_name + ' ' + (customer.user.last_name || '') : 'N/A'}</td>
                                        <td>${customer.user ? customer.user.email : 'N/A'}</td>
                                        <td>${customer.user ? customer.user.phone : 'N/A'}</td>
                                        <td>${customer.address}</td>
                                        <td>${registrationDate}</td>
                                        <td>
                                            <button onclick="editCustomer(${customer.id})">Edit</button>
                                            <button onclick="viewCustomerDetail(${customer.id})">Detail</button>
                                        </td>
                                    </tr>
                                `);
                            });
                        } else {
                            $('#customer-list').append(`<tr><td colspan="7">No customers found.</td></tr>`);
                        }
                        renderPagination(response);
                    },
                    error: function(xhr) {
                        showMessage('Error loading customers: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.responseText), 'danger');
                    }
                });
            }

            function renderPagination(response) {
                $('#pagination-links').empty();
                if (response.last_page > 1) {
                    // Previous Button
                    if (response.current_page > 1) {
                        $('#pagination-links').append(`<button data-page="${response.current_page - 1}">Previous</button>`);
                    }

                    // Page Numbers
                    for (let i = 1; i <= response.last_page; i++) {
                        $('#pagination-links').append(`<button data-page="${i}" class="${i === response.current_page ? 'active' : ''}">${i}</button>`);
                    }

                    // Next Button
                    if (response.current_page < response.last_page) {
                        $('#pagination-links').append(`<button data-page="${response.current_page + 1}">Next</button>`);
                    }
                }
            }

            // Handle pagination clicks
            $('#pagination-links').on('click', 'button', function() {
                const page = $(this).data('page');
                if (page) {
                    fetchCustomers(page, currentSearch, currentStartDate, currentEndDate);
                }
            });

            // Handle search and filter
            $('#filter-btn').on('click', function() {
                const search = $('#search-input').val();
                const startDate = $('#start_date').val();
                const endDate = $('#end_date').val();
                fetchCustomers(1, search, startDate, endDate);
            });

            // Initial load
            fetchCustomers();

            // --- Form Submission (Add/Update) ---
            $('#customer-form').on('submit', function(e) {
                e.preventDefault();
                const customerId = $('#customer-id').val();
                let url = "{{ route('api.customers.store') }}";
                let method = 'POST';

                const formData = {
                    _token: $('input[name="_token"]').val(),
                    first_name: $('#first_name').val(),
                    last_name: $('#last_name').val(),
                    email: $('#email').val(),
                    phone: $('#phone').val(),
                    address: $('#address').val(),
                    kelurahan: $('#kelurahan').val(),
                    kecamatan: $('#kecamatan').val(),
                    kota: $('#kota').val(),
                    provinsi: $('#provinsi').val(),
                    kode_pos: $('#kode_pos').val(),
                    latitude: $('#latitude').val(),
                    longitude: $('#longitude').val(),
                    no_rekening: $('#no_rekening').val(),
                    buku_rekening: $('#buku_rekening').val(),
                    referral_id: $('#referral_id').val(),
                    point: $('#point').val(),
                    default_address: $('#default_address').val(),
                };

                if (customerId) {
                    url = `/api/customers/${customerId}`;
                    method = 'PUT';
                    // Only send password if it's explicitly set for update (not default empty field)
                    if ($('#password').val()) {
                        formData.password = $('#password').val();
                    }
                } else {
                    formData.password = $('#password').val(); // Password is required for new user
                }


                $.ajax({
                    url: url,
                    method: method,
                    data: formData,
                    success: function(response) {
                        showMessage(response.message, 'success');
                        hideForm(); // Hide the form after successful submission
                        fetchCustomers(currentPage, currentSearch, currentStartDate, currentEndDate); // Refresh list
                    },
                    error: function(xhr) {
                        let errorMessage = 'Error saving customer.';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage = Object.values(xhr.responseJSON.errors).flat().join('\n');
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        showMessage(errorMessage, 'danger');
                    }
                });
            });

            // --- Edit Customer ---
            window.editCustomer = function(id) {
                hideDetail(); // Close detail if open
                $.ajax({
                    url: `/api/customers/${id}`,
                    method: 'GET',
                    success: function(customer) {
                        $('#customer-id').val(customer.id);
                        $('#first_name').val(customer.user.first_name);
                        $('#last_name').val(customer.user.last_name);
                        $('#email').val(customer.user.email);
                        $('#phone').val(customer.user.phone);
                        $('#address').val(customer.address);
                        $('#kelurahan').val(customer.kelurahan);
                        $('#kecamatan').val(customer.kecamatan);
                        $('#kota').val(customer.kota);
                        $('#provinsi').val(customer.provinsi);
                        $('#kode_pos').val(customer.kode_pos);
                        $('#latitude').val(customer.latitude);
                        $('#longitude').val(customer.longitude);
                        $('#no_rekening').val(customer.no_rekening);
                        $('#buku_rekening').val(customer.buku_rekening);
                        $('#referral_id').val(customer.referral_id);
                        $('#point').val(customer.point);
                        $('#default_address').val(customer.default_address);

                        $('#form-title').text('Update Customer');
                        $('#submit-btn').text('Update Customer');
                        $('#password-group').hide(); // Hide password field on update
                        $('#password').removeAttr('required'); // Remove required for update
                        showForm(); // Show the form
                    },
                    error: function(xhr) {
                        showMessage('Error fetching customer for edit: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.responseText), 'danger');
                    }
                });
            };

            // --- View Customer Detail ---
            window.viewCustomerDetail = function(id) {
                hideForm(); // Close form if open
                $.ajax({
                    url: `/api/customers/${id}`,
                    method: 'GET',
                    success: function(customer) {
                        let detailHtml = `
                            <p><strong>ID:</strong> ${customer.id}</p>
                            <p><strong>Name:</strong> ${customer.user.first_name} ${customer.user.last_name || ''}</p>
                            <p><strong>Email:</strong> ${customer.user.email}</p>
                            <p><strong>Phone:</strong> ${customer.user.phone}</p>
                            <p><strong>Address:</strong> ${customer.address}</p>
                            <p><strong>Kelurahan:</strong> ${customer.kelurahan || 'N/A'}</p>
                            <p><strong>Kecamatan:</strong> ${customer.kecamatan || 'N/A'}</p>
                            <p><strong>Kota:</strong> ${customer.kota || 'N/A'}</p>
                            <p><strong>Provinsi:</strong> ${customer.provinsi || 'N/A'}</p>
                            <p><strong>Kode Pos:</strong> ${customer.kode_pos || 'N/A'}</p>
                            <p><strong>Latitude:</strong> ${customer.latitude || 'N/A'}</p>
                            <p><strong>Longitude:</strong> ${customer.longitude || 'N/A'}</p>
                            <p><strong>No Rekening:</strong> ${customer.no_rekening || 'N/A'}</p>
                            <p><strong>Buku Rekening:</strong> ${customer.buku_rekening || 'N/A'}</p>
                            <p><strong>Referral ID:</strong> ${customer.referral_id || 'N/A'}</p>
                            <p><strong>Point:</strong> ${customer.point || 'N/A'}</p>
                            <p><strong>Default Address:</strong> ${customer.default_address || 'N/A'}</p>
                            <p><strong>Registration Date:</strong> ${new Date(customer.user.created_at).toLocaleString()}</p>
                        `;
                        $('#customer-detail-content').html(detailHtml);
                        showDetail(); // Show the detail section
                    },
                    error: function(xhr) {
                        showMessage('Error fetching customer details: ' + (xhr.responseJSON ? xhr.responseJSON.message : xhr.responseText), 'danger');
                    }
                });
            };

            // --- Message Display Function ---
            function showMessage(message, type) {
                const messageBox = $('#response-message');
                messageBox.removeClass('alert-success alert-danger').addClass('alert-' + type).text(message).fadeIn().delay(5000).fadeOut();
            }
        });
    </script>
@endsection