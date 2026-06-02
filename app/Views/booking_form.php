<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking Form</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto">
<style>
/* Google Forms style same as before */
body { font-family: 'Roboto', sans-serif; background-color:#f8f9fa; padding:40px; }
h2 { text-align:center; color:#202124; }
form { max-width:600px; margin:0 auto; background:#fff; padding:30px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.1);}
p { margin-top:20px; font-weight:500; color:#202124; }
select, input[type=text], input[type=email] { width:100%; padding:12px; margin-top:8px; border-radius:4px; border:1px solid #dfe1e5; font-size:16px; transition:border-color .2s, background-color .2s; }
select:focus, input[type=text]:focus, input[type=email]:focus { outline:none; border-color:#4285f4; box-shadow:0 1px 3px rgba(66,133,244,0.3);}
input[type=submit] { background:#1a73e8; color:white; padding:14px 20px; margin-top:20px; border:none; border-radius:4px; cursor:pointer; font-size:16px; transition:background-color .2s;}
input[type=submit]:hover { background:#1669c1; }
#noOptionsMsg { max-width:600px; margin:50px auto; background:#fff3cd; color:#856404; padding:20px; border-radius:6px; border:1px solid #ffeeba; text-align:center; font-weight:600; font-size:18px;}
select option.available { background-color:#e6f4ea; color:#196f3d; }
select option.full { background-color:#f0f0f0; color:#999; }
</style>
</head>
<body>
<h2>Booking Form</h2>

<form id="bookingForm">
<div id="questionsContainer"></div>
Name: <input type="text" name="name" required><br><br>
Email: <input type="email" name="email" required><br><br>
<input type="submit" value="Submit">
</form>

<p id="noOptionsMsg" style="display:none;">This form is no longer accepting responses.</p>

<script>
// Load form dynamically from CI
function loadForm() {
    fetch('<?= site_url("booking/loadQuestions") ?>')
    .then(res => res.json())
    .then(data => {
        const container = document.getElementById('questionsContainer');
        container.innerHTML = '';
        let allFull = true;

        data.forEach(q => {
            const p = document.createElement('p');
            p.innerHTML = `<strong>${q.title}</strong>`;
            container.appendChild(p);

            if(q.options.length>0){
                const select = document.createElement('select');
                select.name = `question_${q.id}`;
                select.required = true;

                q.options.forEach(opt=>{
                    const option = document.createElement('option');
                    option.value = opt.id;
                    option.textContent = opt.option_text;
                    if(opt.disabled){
                        option.disabled = true;
                        option.classList.add('full');
                        option.textContent += ' (Full)';
                    } else {
                        option.classList.add('available');
                        allFull = false;
                    }
                    select.appendChild(option);
                });

                container.appendChild(select);
                container.appendChild(document.createElement('br'));
                container.appendChild(document.createElement('br'));
            }
        });

        const form = document.getElementById('bookingForm');
        const msg = document.getElementById('noOptionsMsg');
        if(allFull || data.length===0){
            form.style.display='none';
            msg.style.display='block';
        } else {
            form.style.display='block';
            msg.style.display='none';
        }
    });
}

loadForm();
setInterval(loadForm, 5000);

document.getElementById('bookingForm').addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);
    fetch('<?= site_url("booking/submit") ?>', {method:'POST', body:formData})
    .then(res => res.text())
    .then(msg=>{
        alert(msg);
        loadForm();
        this.reset();
    });
});
</script>
</body>
</html>