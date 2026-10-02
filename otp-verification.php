<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Careers at Allenhouse" />
    <meta property="og:description"
        content="Explore exciting job opportunities at Allenhouse Public School and become part of our dedicated faculty." />
    <meta property="og:url" content="https://www.allenhouseschools.com/job-openings" />
    <title>Careers at Allenhouse</title>
    <?php include "includes/head.php" ?>
    <link rel="canonical" href="https://www.allenhouseschools.com/job-openings" />

    <meta name="description"
        content="Explore exciting job opportunities at Allenhouse Public School and become part of our dedicated faculty.">
</head>

<body>

    <?php include "includes/header.php" ?>

    <div class="main relative top-[91px] mb-[120px] ">

        <div class="mx-auto container flex flex-col items-center mt-10">
            <img src=""
                class="w-[214px] h-[214px]" alt="">
            <p class="text-[32px] font-[600] mt-7">OTP Verification</p>
            <p class="font-[400] text-[16px] text-[#808080] mt-3 text-center">Enter the verification code we just sent
                to your email address</p>

                <div class="grid grid-cols-4 gap-1 sm:w-[20%] mt-7 otp-input-fields">
                        <input type="text"
                            class="field 1 p-2 border-2 border-gray-200 rounded-[5px] sm:w-[50px] w-[40px] text-center outline-[#223B71] otp__digit otp__field__1"
                            maxlength="1" oninput="moveFocus(0)">
                        <input type="text"
                            class="field 2 p-2 border-2 border-gray-200 rounded-[5px] sm:w-[50px] w-[40px] text-center outline-[#223B71] otp__digit otp__field__2"
                            maxlength="1" oninput="moveFocus(1)">
                        <input type="text"
                            class="field 3 p-2 border-2 border-gray-200 rounded-[5px] sm:w-[50px] w-[40px] text-center outline-[#223B71] otp__digit otp__field__3"
                            maxlength="1" oninput="moveFocus(2)">
                        <input type="text"
                            class="field 4 p-2 border-2 border-gray-200 rounded-[5px] sm:w-[50px] w-[40px] text-center outline-[#223B71] otp__digit otp__field__4"
                            maxlength="1" oninput="moveFocus(3)">
                    </div>


            <button class="bg-[#223B71] text-white rounded-full py-2 w-[20%] font-[600] mt-7">Verify</button>

            <p class="font-[400] text-[14px] text-[#414141] mt-4">Didn’t receive a code? <span><a href=""
                        class="font-[600] text-[14px] text-[#223B71]">Resend OTP</a></span></p>

        </div>



    </div>


    <?php include "includes/footer.php" ?>

    <?php include "includes/foot.php" ?>


    <script>
   var otp_inputs = document.querySelectorAll(".otp__digit");

otp_inputs.forEach((input) => {
  input.addEventListener("input", handle_next_input);
});

function handle_next_input(event) {
  let current = event.target;
  let index = Array.from(otp_inputs).indexOf(current);

  // If the backspace key is pressed and we are not at the first input
  if (event.keyCode === 8 && index > 0) {
    current.previousElementSibling.focus();
  } 
  // If a digit key is pressed
  else if (event.key >= "0" && event.key <= "9") {
    // Move to the next input if there is one
    if (index < otp_inputs.length - 1) {
      current.nextElementSibling.focus();
    }
  }

  // Update the OTP status display
  let _finalKey = "";
  otp_inputs.forEach(({ value }) => {
    _finalKey += value;
  });

  // Show OTP status based on the length
  const otpDisplay = document.querySelector("#_otp");
  if (_finalKey.length === 4) {
    otpDisplay.classList.replace("_notok", "_ok");
    otpDisplay.innerText = _finalKey;
  } else {
    otpDisplay.classList.replace("_ok", "_notok");
    otpDisplay.innerText = _finalKey;
  }
}

    </script>
</body>

</html>