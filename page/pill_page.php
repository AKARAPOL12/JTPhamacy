<div class="container">
    <div class="row">
        <div class="col-6 mb-4">
            <button class="btn btn-light w-100 h-100 btn-sick" id="addpill"
                style="background:#D4EFDF">เพิ่มข้อมูลยา</button>
        </div>
        <div class="col-6 mb-4">
            <button class="btn btn-light w-100 h-100 btn-sick" onclick="pill_tbl()" id="listpill"
                style="background:#FDEBD0">ดูรายชื่อยา</button>
        </div>

        <div class="col-lg-12" id="pill_page_manage" style="display:none;">

        </div>
        
        <script>
            
        $('#addpill').click(function() {
            $.ajax({
                url: "page/pill_page_manage.php",
                type: "POST",
                cache: false,
                success: function(data) {
                    $('#listpill_page').hide();
                    $('#pill_page_manage').show();
                    $('#pill_page_manage').html(data);
                    
                    const form = document.querySelector(".form");
const dropdowns = document.querySelectorAll(".dropdown");

// Check if Dropdowns are Exist
// Loop Dropdowns and Create Custom Dropdown for each Select Element
if (dropdowns.length > 0) {
    dropdowns.forEach((dropdown) => {
        createCustomDropdown(dropdown);
    });
}

// Check if Form Element Exist on Page
if (form !== null) {
    form.addEventListener("submit", (e) => {
        e.preventDefault();
    });
}

// Create Custom Dropdown
function createCustomDropdown(dropdown) {
    // Get All Select Options
    // And Convert them from NodeList to Array
    const options = dropdown.querySelectorAll("option");
    const optionsArr = Array.prototype.slice.call(options);

    // Create Custom Dropdown Element and Add Class Dropdown
    const customDropdown = document.createElement("div");
    customDropdown.classList.add("dropdown");
    dropdown.insertAdjacentElement("afterend", customDropdown);

    // Create Element for Selected Option
    const selected = document.createElement("div");
    selected.classList.add("dropdown-select");
    selected.textContent = optionsArr[0].textContent;
    customDropdown.appendChild(selected);

    // Create Element for Dropdown Menu
    // Add Class and Append it to Custom Dropdown
    const menu = document.createElement("div");
    menu.classList.add("dropdown-menu");
    customDropdown.appendChild(menu);
    selected.addEventListener("click", toggleDropdown.bind(menu));

    // Create Search Input Element
    const search = document.createElement("input");
    search.placeholder = "Search...";
    search.type = "text";
    search.classList.add("dropdown-menu-search");
    menu.appendChild(search);

    // Create Wrapper Element for Menu Items
    // Add Class and Append to Menu Element
    const menuInnerWrapper = document.createElement("div");
    menuInnerWrapper.classList.add("dropdown-menu-inner");
    menu.appendChild(menuInnerWrapper);

    // Loop All Options and Create Custom Option for Each Option
    // And Append it to Inner Wrapper Element
    optionsArr.forEach((option) => {
        const item = document.createElement("div");
        item.classList.add("dropdown-menu-item");
        item.dataset.value = option.value;
        item.textContent = option.textContent;
        menuInnerWrapper.appendChild(item);

        item.addEventListener(
            "click",
            setSelected.bind(item, selected, dropdown, menu)
        );
    });

    // Add Selected Class to First Custom Select Option
    menuInnerWrapper.querySelector("div").classList.add("selected");

    // Add Input Event to Search Input Element to Filter Items
    // Add Click Event to Element to Close Custom Dropdown if Clicked Outside
    // Hide the Original Dropdown(Select)
    search.addEventListener("input", filterItems.bind(search, optionsArr, menu));
    document.addEventListener(
        "click",
        closeIfClickedOutside.bind(customDropdown, menu)
    );
    dropdown.style.display = "none";
}

// Toggle for Display and Hide Dropdown
function toggleDropdown() {
    if (this.offsetParent !== null) {
        this.style.display = "none";
    } else {
        this.style.display = "block";
        this.querySelector("input").focus();
    }
}

// Set Selected Option
function setSelected(selected, dropdown, menu) {
    // Get Value and Label from Clicked Custom Option
    const value = this.dataset.value;
    const label = this.textContent;

    // Change the Text on Selected Element
    // Change the Value on Select Field
    selected.textContent = label;
    dropdown.value = value;

    // Close the Menu
    // Reset Search Input Value
    // Remove Selected Class from Previously Selected Option
    // And Show All Div if they Were Filtered
    // Add Selected Class to Clicked Option
    menu.style.display = "none";
    menu.querySelector("input").value = "";
    menu.querySelectorAll("div").forEach((div) => {
        if (div.classList.contains("is-select")) {
            div.classList.remove("is-select");
        }
        if (div.offsetParent === null) {
            div.style.display = "block";
        }
    });
    this.classList.add("is-select");
}

// Filter the Items
function filterItems(itemsArr, menu) {
    // Get All Custom Select Options
    // Get Value of Search Input
    // Get Filtered Items
    // Get the Indexes of Filtered Items
    const customOptions = menu.querySelectorAll(".dropdown-menu-inner div");
    const value = this.value.toLowerCase();
    const filteredItems = itemsArr.filter((item) =>
        item.value.toLowerCase().includes(value)
    );
    const indexesArr = filteredItems.map((item) => itemsArr.indexOf(item));

    // Check if Option is not Inside Indexes Array
    // And Hide it and if it is Inside Indexes Array and it is Hidden Show it
    itemsArr.forEach((option) => {
        if (!indexesArr.includes(itemsArr.indexOf(option))) {
            customOptions[itemsArr.indexOf(option)].style.display = "none";
        } else {
            if (customOptions[itemsArr.indexOf(option)].offsetParent === null) {
                customOptions[itemsArr.indexOf(option)].style.display = "block";
            }
        }
    });
}

// Close Dropdown if Clicked Outside Dropdown Element
function closeIfClickedOutside(menu, e) {
    if (
        e.target.closest(".dropdown") === null &&
        e.target !== this &&
        menu.offsetParent !== null
    ) {
        menu.style.display = "none";
    }
}
                }
            });
        });
        $('#listpill').click(function() {
            $('#pill_page_manage').hide();
            $('#listpill_page').show();
        });
        </script>

        <div class="col-lg-12" id="listpill_page" style="display:none;">
            <div class="form-floating my-2">
                <input type="text" class="form-control" id="myInput_pill" placeholder="Password">
                <label for="floatingPassword">ค้นหาข้อมูล</label>
            </div>
           <div class="" id="badge_type_b" style="font-size:12pt"></div>
           <script>
             badge_type_b();
                function badge_type_b(){
                    $.ajax({
                                              url: "page/action.php?case=badge_type_b",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#badge_type_b').html(data);      
                                              }
                                          });
                }
           </script>
            <div class="offcanvas offcanvas-end w-auto" tabindex="-1" id="offcanvasRight"
                aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header">
                    <h5 id="offcanvasRightLabel">จัดการประเภท</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <form action="" method="post" id="add_type_pill">
                    <div class="form-floating my-2">
                        <input type="text" class="form-control" id="type_pill_name" name="type_pill_name" placeholder="Password">
                        <label for="type_pill_name">ชื่อประเภท</label>
                    </div>
                    <button class="btn btn-primary w-100 my-2" type="submit">เพิ่มประเภท</button>
                    </form>
                    <form action="" method="post" id="edit_type_pill" style="display:none;">
                    <div class="form-floating my-2">
                        <input type="hidden" class="form-control" id="type_pill_id" name="type_pill_id" placeholder="Password">
                        <input type="text" class="form-control" id="type_pill_name" name="type_pill_name" placeholder="Password">
                        <label for="type_pill_name">ชื่อประเภท</label>
                    </div>
                    <button class="btn btn-warning w-100 my-2" type="submit">แก้ไขประเภท</button>
                    
                    </form>
                    <button class="btn btn-secondary w-100 my-2" id="cancel_edit_type_pill" style="display:none;">ยกเลิก</button>
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">ชื่อประเภท</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="type_pill_tbl">
                           
                        </tbody>
                    </table>
                </div>
            </div>
            <script>
                $('#cancel_edit_type_pill').click(function(){
                    $('#add_type_pill').show();
                    $('#edit_type_pill').hide();
                    $('#cancel_edit_type_pill').hide();
                })
                type_pill_tbl();
                function type_pill_tbl(){
                    $.ajax({
                                              url: "page/action.php?case=type_pill_tbl",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#type_pill_tbl').html(data);      
                                              }
                                          });
                }
            </script>
            <hr>
            <div class="table-responsive text-nowrap">
                <table class="table small ">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">ชื่อยา</th>
                            <th scope="col">ประเภท</th>
                            <th scope="col">รายละเอียด</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody id="pill_tbl">
                       
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function(){
  $("#myInput_pill").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#pill_tbl tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight1" aria-labelledby="offcanvasRightLabel">
  <div class="offcanvas-header">
    <h5 id="offcanvasRightLabel1"></h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body" id="pill_page_manage_edit">
    ...
  </div>
</div>

<script>
     pill_tbl();
                function pill_tbl(){
                    $.ajax({
                                              url: "page/action.php?case=pill_tbl",
                                              type: "POST",
                                              cache: false,
                                              success: function(data) {
                                                  $('#pill_tbl').html(data);      
                                              }
                                          });
                }
</script>
<script>
$("#add_type_pill").on('submit', (function(e) {
        e.preventDefault();
    $.ajax({
        url: "page/action.php?case=add_type_pill",
        type: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {
            $("#err").fadeOut();
        },
        success: function(data) {
            $('#type_pill_name').val('');
            type_pill_tbl();
            badge_type_b();
        },
        error: function(e) {
            $("#err").html(e).fadeIn();
        }
    });
}));
$("#edit_type_pill").on('submit', (function(e) {
        e.preventDefault();
    $.ajax({
        url: "page/action.php?case=edit_type_pill",
        type: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {
            $("#err").fadeOut();
        },
        success: function(data) {
            $('#cancel_edit_type_pill').click();
            type_pill_tbl();
            badge_type_b();
        },
        error: function(e) {
            $("#err").html(e).fadeIn();
        }
    });
}));
</script>
<style>
.table-responsive {
    height: 550px;
    overflow: scroll;

}
</style>