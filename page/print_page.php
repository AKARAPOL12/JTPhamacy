<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="container">
                <div class="progress-wrap">
                    <div class="progress" id="progress"></div>
                    <div class="progress1" id="progress1"></div>
                    <div class="step active">1</div>
                    <div class="step">2</div>
                    <div class="step">3</div>
                    <div class="step">4</div>
                    <div class="step">5</div>
                </div>
                <div class="container mb-3">
                    <div class="row">
                        <div class="col-12 page_step"></div>
                       
                    </div>
                </div>
             
              
               
                <!-- <button class="btn btn-success float-end" style="background:#45B39D" id="customer_page1"><i class="fa-solid fa-user-plus"></i> คนไข้ใหม่</button> -->
                
            </div>
        </div>
    </div>
</div>
<form action="" method="post" id="print_form">
<input type="hidden" name="customer_id" id="customer_id">
<input type="hidden" name="customer_hn" id="customer_hn">
<input type="hidden" name="customer_name" id="customer_name">
<input type="hidden" name="type_pill_id" id="type_pill_id">
<input type="hidden" name="pill_id" id="pill_id">
<input type="hidden" name="queue_id" id="queue_id">
<input type="hidden" name="pickprint" id="pickprint">
</form>


<script>
    $('#customer_page1').click(function(){
        $('#exampleModalLabel').html('ข้อมูลคนไข้');
            $('.modal-body').html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>');
            $.ajax({
                url: "page/customer_page.php",
                type: "POST",
                cache: false,
                success: function(data) {
                    $('.modal-body').html(data);
                }
            });
    })
</script>

<style>
.progress-wrap {
    width: 100%;

    margin-bottom: 40px;
    position: relative;
    display: flex;
    justify-content: space-between;
}

.progress-wrap::before {
    content: "";
    width: 100%;
    height: 4px;

    position: absolute;
    top: 50%;
    left: 0;
    transform: translateY(-50%);
    z-index: -1;
    transition: 0.3s ease-in-out;
    background-color: #e6e6e6;
}

.progress {
    width: 0;
    height: 4px;

    position: absolute;
    top: 50%;
    left: 0;
    transform: translateY(-50%);
    z-index: 2;
    transition: 0.3s ease-in-out;
    background-color: #0275d8;
}
.progress1 {
    width: 100%;
    height: 4px;

    position: absolute;
    top: 50%;
    left: 0;
    transform: translateY(-50%);
    z-index: 1;
    transition: 0.3s ease-in-out;
    background-color: #DCDCDC;
}

.step {
    width: 40px;
    height: 40px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #333;
    z-index: 3;
    background-color: #fff;
    border: 3px solid #e6e6e6;
    border-radius: 50%;
    transition: 0.3s ease-in-out;
}

.step.active {
    border-color: #0275d8;
}

.btn1 {
    margin: 10px;
    padding: 8px 30px;

    font-size: 14px;
    color: #fff;
    background-color: #0275d8;
    border-radius: 10px;
    border: 0;
    cursor: pointer;
    transition: transform 0.2s ease-in-out;
    outline: none;
}

.btn1:active {
    transform: scale(0.96);
}

.btn1:disabled {
    color: #666;
    background-color: #e6e6e6;
    cursor: not-allowed;
}
</style>
