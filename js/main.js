$(function() {
	function getCsrfToken() {
		return $('meta[name="csrf-token"]').attr('content') || $('input[name="csrf_token"]').val() || '';
	}

	// User Registration
	$("#regsubmit").click(function(e) {
		e.preventDefault();
		var csrfToken = getCsrfToken();

		$.ajax({
			type: "POST",
			url: "getregister.php",
			headers: { "X-CSRF-Token": csrfToken },
			data: {
				name: $("#name").val(),
				username: $("#username").val(),
				password: $("#password").val(),
				email: $("#email").val(),
				csrf_token: csrfToken
			},
			success: function(data) {
				$("#state").html(data);
			},
			error: function(xhr) {
				$("#state").html("<span class='error'>Request failed (" + xhr.status + "). Please refresh and try again.</span>");
			}
		});
		return false;
	});

	// User Login
	$("#loginsubmit").click(function(e) {
		e.preventDefault();
		var csrfToken = getCsrfToken();

		$.ajax({
			type: "POST",
			url: "getlogin.php",
			headers: { "X-CSRF-Token": csrfToken },
			data: {
				email: $("#email").val(),
				password: $("#password").val(),
				csrf_token: csrfToken
			},
			success: function(data) {
				var res = $.trim(data);
				if (res === "empty") {
					$(".empty").show();
					setTimeout(function() { $(".empty").fadeOut(); }, 4000);
				} else if (res === "disable") {
					$(".disable").show();
					setTimeout(function() { $(".disable").fadeOut(); }, 4000);
				} else if (res === "error") {
					$(".error").show();
					setTimeout(function() { $(".error").fadeOut(); }, 4000);
				} else if (res === "success") {
					window.location = "exam.php";
				} else {
					$(".error").show();
					setTimeout(function() { $(".error").fadeOut(); }, 4000);
				}
			},
			error: function() {
				$(".error").show();
				setTimeout(function() { $(".error").fadeOut(); }, 4000);
			}
		});
		return false;
	});
});
