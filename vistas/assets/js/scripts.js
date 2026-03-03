$(document).on("click", ".btnEliminarCliente", function () {
  var id_cliente = $(this).attr("id_cliente");

  Swal.fire({
    title: "Está seguro de eliminar el cliente?",
    text: "Sino lo está puede cancelar la acción",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    cancelButtonText: "Cancelar",
    confirmButtonText: "Si, eliminar cliente",
  }).then(function (result) {
    if (result.value) {
      window.location =
        $("#url").val() + "index.php?pagina=clientes&id_cliente_eliminar=" + id_cliente;
    }
  });
});


$(document).on("click", ".btnEliminarProfesor", function () {
  var id_profesor = $(this).attr("id_profesor");

  Swal.fire({
    title: "Está seguro de eliminar el profesor?",
    text: "Sino lo está puede cancelar la acción",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    cancelButtonText: "Cancelar",
    confirmButtonText: "Si, eliminar profesor",
  }).then(function (result) {
    if (result.value) {
      window.location =
        $("#url").val() + "index.php?pagina=profesores&id_profesor_eliminar=" + id_profesor;
    }
  });
});



$(document).on("click", ".btnEliminarEspecialidad", function () {
  var id_especialidad = $(this).attr("id_especialidad");

  Swal.fire({
    title: "Está seguro de eliminar la especialidad?",
    text: "Sino lo está puede cancelar la acción",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    cancelButtonText: "Cancelar",
    confirmButtonText: "Si, eliminar especialidad",
  }).then(function (result) {
    if (result.value) {
      window.location =
        $("#url").val() + "index.php?pagina=especialidades&id_especialidad_eliminar=" + id_especialidad;
    }
  });
});

$(document).ready(function () {
  $(document).on("click", ".btnEliminar_Plan", function () {
    console.log("Botón de eliminación clicado."); // Línea de depuración
    var id_Plan = $(this).attr("id_plan");

    Swal.fire({
      title: "¿Está seguro de eliminar el plan de entrenamiento?",
      text: "Si no lo está, puede cancelar la acción.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      cancelButtonText: "Cancelar",
      confirmButtonText: "Sí, eliminar el plan",
    }).then(function (result) {
      if (result.value) {
        window.location =
          $("#url").val() + "index.php?pagina=planes&id_plan_eliminar=" + id_Plan;
      }
    });
  });
});

$(document).on("click", ".btnEliminarPago", function () {
  var id_pago = $(this).attr("id_pago");

  Swal.fire({
      title: "¿Está seguro de eliminar este pago?",
      text: "Si no está seguro, puede cancelar la acción",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      cancelButtonText: "Cancelar",
      confirmButtonText: "Sí, eliminar el pago",
  }).then(function (result) {
      if (result.value) {
          window.location = $("#url").val() + "index.php?pagina=pagos&id_pago_eliminar=" + id_pago;
      }
  });
});




/*=============================================
Función Sweetalert
=============================================*/
function fncSweetAlert(type, text, url) {
  switch (type) {
    /*=============================================
   Cuando ocurre un error
   =============================================*/
    case "error":
      if (url == null) {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: text,
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: text,
        }).then((result) => {
          if (result.value) {
            window.open(url, "_top");
          }
        });
      }
      break;
    /*=============================================
   Cuando es correcto
   =============================================*/
    case "success":
      if (url == null) {
        Swal.fire({
          icon: "success",
          title: "OK",
          text: text,
        });
      } else {
        Swal.fire({
          icon: "success",
          title: "OK",
          text: text,
        }).then((result) => {
          if (result.value) {
            window.open(url, "_top");
          }
        });
      }
      break;
    /*=============================================
   Cuando estamos precargando
   =============================================*/
    case "loading":
      Swal.fire({
        allowOutsideClick: false,
        icon: "info",
        text: text,
      });
      Swal.showLoading();
      break;
    /*=============================================
   Cuando necesitamos cerrar la alerta suave
   =============================================*/
    case "close":
      Swal.close();
      break;

    case "confirm":
      return new Promise((resolve) => {
        Swal.fire({
          text: text,
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          cancelButtonText: "Cancel",
          confirmButtonText: "Si, eliminar!",
        }).then(function (result) {
          resolve(result.value);
        });
      });
      break;
  }
}
