<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการข้อมูลสมาชิก (Member Management)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">ระบบจัดการข้อมูลสมาชิก</h4>
            <button class="btn btn-light btn-sm" onclick="openAddModal()">+ เพิ่มสมาชิกใหม่</button>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th width="20%">รหัสบุคลากร/นักศึกษา</th>
                        <th width="30%">ชื่อ-นามสกุล</th>
                        <th width="25%">คณะต้นสังกัด</th>
                        <th width="20%">จัดการ</th>
                    </tr>
                </thead>
                <tbody id="memberTableBody">
                    </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="memberModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">เพิ่มข้อมูลสมาชิก</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="memberForm">
            <input type="hidden" id="member_db_id">
            <div class="mb-3">
                <label class="form-label">รหัสบุคลากร/นักศึกษา</label>
                <input type="text" class="form-control" id="member_id" required>
            </div>
            <div class="mb-3">
                <label class="form-label">ชื่อ-นามสกุล</label>
                <input type="text" class="form-control" id="fullname" required>
            </div>
            <div class="mb-3">
                <label class="form-label">คณะต้นสังกัด</label>
                <input type="text" class="form-control" id="faculty" required>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        <button type="button" class="btn btn-primary" onclick="saveData()">บันทึกข้อมูล</button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>

<script>
    // โหลดข้อมูลทันทีเมื่อเปิดหน้าเว็บ
    $(document).ready(function() {
        loadData();
    });

    // ฟังก์ชันโหลดข้อมูล (Read)
    function loadData() {
        $.ajax({
            url: 'action/member_action.php',
            type: 'POST',
            data: { action: 'read' },
            dataType: 'json',
            success: function(response) {
                let html = '';
                if(response.length > 0) {
                    $.each(response, function(index, row) {
                        html += `<tr>
                            <td>${index + 1}</td>
                            <td>${row.member_id}</td>
                            <td>${row.fullname}</td>
                            <td>${row.faculty}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editData(${row.id})">แก้ไข</button>
                                <button class="btn btn-danger btn-sm" onclick="deleteData(${row.id})">ลบ</button>
                            </td>
                        </tr>`;
                    });
                } else {
                    html = '<tr><td colspan="5" class="text-center">ไม่มีข้อมูล</td></tr>';
                }
                $('#memberTableBody').html(html);
            }
        });
    }

    // เปิด Modal สำหรับเพิ่มข้อมูล
    function openAddModal() {
        $('#memberForm')[0].reset();
        $('#member_db_id').val('');
        $('#modalTitle').text('เพิ่มข้อมูลสมาชิกใหม่');
        $('#memberModal').modal('show');
    }

    // ฟังก์ชันบันทึกข้อมูล (Create & Update)
    function saveData() {
        let id = $('#member_db_id').val();
        let actionType = id ? 'update' : 'create';
        
        let data = {
            action: actionType,
            id: id,
            member_id: $('#member_id').val(),
            fullname: $('#fullname').val(),
            faculty: $('#faculty').val()
        };

        if(data.member_id === '' || data.fullname === '' || data.faculty === '') {
            $.alert({ title: 'แจ้งเตือน!', content: 'กรุณากรอกข้อมูลให้ครบถ้วน', type: 'red' });
            return;
        }

        $.ajax({
            url: 'action/member_action.php',
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success') {
                    $('#memberModal').modal('hide');
                    loadData(); // รีเฟรชตาราง
                } else {
                    $.alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล');
                }
            }
        });
    }

    // ฟังก์ชันดึงข้อมูลมาแสดงใน Modal เพื่อแก้ไข (Update - Get Data)
    function editData(id) {
        $.ajax({
            url: 'action/member_action.php',
            type: 'POST',
            data: { action: 'get_single', id: id },
            dataType: 'json',
            success: function(row) {
                $('#member_db_id').val(row.id);
                $('#member_id').val(row.member_id);
                $('#fullname').val(row.fullname);
                $('#faculty').val(row.faculty);
                $('#modalTitle').text('แก้ไขข้อมูลสมาชิก');
                $('#memberModal').modal('show');
            }
        });
    }

    // ฟังก์ชันลบข้อมูลโดยใช้ jQuery Confirm (Delete)
    function deleteData(id) {
        $.confirm({
            title: 'ยืนยันการลบ?',
            content: 'คุณต้องการลบข้อมูลสมาชิกนี้ใช่หรือไม่?',
            type: 'red',
            buttons: {
                confirm: {
                    text: 'ลบข้อมูล',
                    btnClass: 'btn-red',
                    action: function () {
                        $.ajax({
                            url: 'action/member_action.php',
                            type: 'POST',
                            data: { action: 'delete', id: id },
                            dataType: 'json',
                            success: function(res) {
                                if(res.status === 'success') {
                                    loadData();
                                }
                            }
                        });
                    }
                },
                cancel: {
                    text: 'ยกเลิก'
                }
            }
        });
    }
</script>
</body>
</html>