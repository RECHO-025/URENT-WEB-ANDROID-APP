<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landlord Registration</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #BBE8FF;
        }

        .form-section {
            background-color: #BBE8FF;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-section h5 {
            background-color: #3B71CA;
            color: white;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 18px;
            text-align: center;
        }

        .form-check-label {
            margin-bottom: 15px;
        }

        #login-left {
            position: absolute;
            left: 0;
            background: #59b6ec61 url('assets/uploads/rent.jpg') no-repeat center center;
            background-size: contain;
        }

        #login-right {
            position: absolute;
            right: 0;
           
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container-fluid {
            max-width: 800px;
            width: 100%;
        }

        .btn-primary {
            background-color: #3B71CA;
            border-color: #3B71CA;
        }

        .btn-primary:hover {
            background-color: #315a9e;
            border-color: #315a9e;
        }

        .form-group label {
            font-weight: bold;
        }
    </style>
</head>
<body>
<main id="main" class="bg-light">
    <div id="login-left">
        <!-- Left side background image -->
    </div>
    <div id="login-right">
        <div class="container-fluid">
            <form id="registration-form">
                <!-- Background Data Section -->
                <div class="form-section">
                    <h5>Background Data</h5>
                    <input type="hidden" name="id" value="<?php echo isset($id) ? $id : ''; ?>">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="business_name">Business Name</label>
                            <input type="text" class="form-control" id="business_name" name="business_name" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="registration_no">Registration No</label>
                            <input type="text" class="form-control" id="registration_no" name="registration_no" required>
                        </div>
                    </div>
                </div>

                <!-- Geographical Location Section -->
                <div class="form-section">
                    <h5>Geographical Location</h5>
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="geographical_description">Geographical Description</label>
                            <textarea class="form-control" id="geographical_description" name="geographical_description" required></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="district">District/City</label>
                            <select class="form-control" id="district" name="district">
                                <option>Select</option>
                                <!-- Populate dynamically -->
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="county">County/Municipality</label>
                            <select class="form-control" id="county" name="county">
                                <option>Select</option>
                                <!-- Populate dynamically -->
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="sub_county">Sub County/Town Council/Division</label>
                            <input type="text" class="form-control" id="sub_county" name="sub_county">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="parish">Parish</label>
                            <input type="text" class="form-control" id="parish" name="parish">
                        </div>
                    </div>
                </div>

                <!-- Contact Details Section -->
                <div class="form-section">
                    <h5>Contact Details</h5>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="telephone_contact">Telephone Contact</label>
                            <input type="text" class="form-control" id="telephone_contact" name="telephone_contact" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="email_address">Email Address</label>
                            <input type="email" class="form-control" id="email_address" name="email_address" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="contact_person">Contact Person Name(s)</label>
                            <input type="text" class="form-control" id="contact_person" name="contact_person" required>
                        </div>
                    </div>
                </div>

                <!-- Account Information Section -->
                <div class="form-section">
                    <h5>Account Information</h5>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="username">User Name</label> 
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="business_initials">Business Initials</label>
                            <input type="text" class="form-control" id="business_initials" name="business_initials" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="landlord_id"></label>
                            <input type="hidden" class="form-control" id="landlord_id" name="landlord_id" value="<?php echo isset($landlord_id) ? $landlord_id :'' ?>">
                        </div>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to the Jotell <a href="#" target="_blank">Terms of Services</a> and <a href="#" target="_blank">Privacy Policy</a>
                    </label>
                </div>

                <!-- Form Buttons -->
                <div class="form-group text-center mt-3">
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <button type="submit" class="btn btn-primary">Create Account</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function () {
    const districts = [
        "Abim", "Adjumani", "Agago", "Alebtong", "Amolatar", "Amudat", "Amuria", "Amuru", "Apac", "Arua",
        "Budaka", "Bududa", "Bugiri", "Bugweri", "Buhweju", "Buikwe", "Bukedea", "Bukomansimbi", "Bukwa",
        "Bulambuli", "Buliisa", "Bundibugyo", "Bunyangabu", "Bushenyi", "Busia", "Butaleja", "Butambala",
        "Butebo", "Buvuma", "Buyende", "Dokolo", "Gomba", "Gulu", "Hoima", "Ibanda", "Iganga", "Isingiro",
        "Jinja", "Kaabong", "Kabale", "Kabarole", "Kaberamaido", "Kagadi", "Kakumiro", "Kalangala", "Kaliro",
        "Kalungu", "Kampala", "Kamuli", "Kamwenge", "Kanungu", "Kapchorwa", "Kapelebyong", "Karenga", "Kasanda",
        "Kasese", "Katakwi", "Kayunga", "Kazo", "Kibaale", "Kiboga", "Kibuku", "Kigezi", "Kikuube", "Kiruhura",
        "Kiryandongo", "Kisoro", "Kitagwenda", "Kitgum", "Koboko", "Kole", "Kotido", "Kumi", "Kwania", "Kween",
        "Kyankwanzi", "Kyegegwa", "Kyenjojo", "Kyotera", "Lamwo", "Lira", "Luwero", "Lwengo", "Lyantonde",
        "Madi Okollo", "Manafwa", "Maracha", "Masaka", "Masindi", "Mayuge", "Mbale", "Mbarara", "Mitooma",
        "Mityana", "Moroto", "Moyo", "Mpigi", "Mubende", "Mukono", "Nabilatuk", "Nakapiripirit", "Nakaseke",
        "Nakasongola", "Namayingo", "Namisindwa", "Namutumba", "Napak", "Nebbi", "Ngora", "Ntoroko", "Ntungamo",
        "Nwoya", "Omoro", "Otuke", "Oyam", "Pader", "Pakwach", "Pallisa", "Rakai", "Rubanda", "Rubirizi",
        "Rukiga", "Rukungiri", "Rwampara", "Sembabule", "Serere", "Sheema", "Sironko", "Soroti", "Tororo",
        "Wakiso", "Yumbe", "Zombo"
    ];

    // Populate the district dropdown
    districts.forEach(district => {
        $('#district').append(new Option(district, district));
    });

    // Event listener for district change to populate counties
    $('#district').on('change', function () {
        const selectedDistrict = $(this).val();
        let counties = [];

        // Dummy data for counties based on selected district
        switch (selectedDistrict) {
            case "Kampala":
                counties = ["Kampala Central", "Kawempe", "Makindye", "Nakawa", "Rubaga"];
                break;
            case "Wakiso":
                counties = ["Busiro", "Kyadondo", "Entebbe", "Kira", "Katabi"];
                break;
            // Add more cases for other districts if necessary
            default:
                counties = ["Select"];
                break;
        }

        // Populate the county dropdown
        $('#county').empty(); // Clear previous options
        counties.forEach(county => {
            $('#county').append(new Option(county, county));
        });
    });

    // Form submit handler with validation and AJAX submission
    $('#registration-form').on('submit', function (e) {
        e.preventDefault(); // Prevent default form submission

        // Retrieve form data
        var formData = $(this).serialize();
        var email = $('#email_address').val();
        var password = $('#password').val();
        var confirmPassword = $('#confirm_password').val();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        var passwordRegex = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[@#$%^&+=]).{8,16}$/;

        // Perform client-side validations
        // Check if terms are accepted
        if (!$('#terms').is(':checked')) {
            alert('You must agree to the terms and conditions.');
            return;
        }

        // Validate email
        if (!emailRegex.test(email)) {
            alert('Please enter a valid email address.');
            return;
        }

        // Validate password
        if (!passwordRegex.test(password)) {
            alert('Password must be between 8-16 characters and include at least one uppercase letter, one lowercase letter, one number, and one special character.');
            return;
        }

        // Check if passwords match
        if (password !== confirmPassword) {
            alert('Passwords do not match.');
            return;
        }

        // If validations pass, send data via AJAX
        $.ajax({
            url: 'ajax.php?action=register_landlord', // URL to your server-side PHP file
            data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
            type: 'POST',
            method: 'POST',
            success: function (response) {
                console.log("Response from server: " + response); // Debugging output
                if (response == 1) {
                    // Redirect or display a success message
                    window.location.href = 'register_success.php';
                } 
                else if(response == 2){
					alert_toast("Registration failed",'success')
					setTimeout(function(){
						location.reload()
					},1500)
				}
               
            },
            error: function (xhr, status, error) {
                console.log("AJAX error: " + error); // Debugging output
                alert('An error occurred during registration: ' + error);
            }
        });
    });
});

</script>

</body>
</html>
