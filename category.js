async function submitForm(action) {
    const form = document.querySelector(`#${action}Form`);
    if (!(form instanceof HTMLFormElement)) {
      console.error(`Form with ID '${action}Form' not found or is not an HTMLFormElement.`);
      return;
    }
    
    const formData = new FormData(form);
    try {
      const response = await fetch(`${action}_category.php`, { method: 'POST', body: formData });
      const result = await response.json();
       
       if (result.status === "success") {
           Swal.fire({
               icon: "success",
               title: "เพิ่มข้อมูลสำเร็จ",
               showConfirmButton: false,
               timer: 1500
           }).then(() => {
               window.location.href = 'productcate.php';
           });
       } else {
           Swal.fire({
               icon: "error",
               title: "เกิดข้อผิดพลาด",
               text: result
           });
       }
   } catch (error) {
       Swal.fire({
           icon: "error",
           title: "เกิดข้อผิดพลาด",
           text: "ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้"
       });
   }
  }

  async function deleteCategory(id) {
    const result = await Swal.fire({ title: 'Confirm Delete', text: 'Are you sure?', icon: 'warning', showCancelButton: true });
    if (result.isConfirmed) {
      try {
        const response = await fetch('delete_category.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id })
        });
        const res = await response.json();
        if (res.status === "success") {
            Swal.fire({
                icon: 'success',
                title: 'ลบสำเร็จ!',
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'เกิดข้อผิดพลาด',
                text: result
            });
        }

      } catch (error) {
        console.error('Error deleting category:', error);
      }
    }
  }