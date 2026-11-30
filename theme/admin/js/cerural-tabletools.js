$(function () {
	function tableElement(button) {
		return $(button).closest(".dataTables_wrapper").find("table").get(0);
	}

	function rowsOf(table) {
		var header = [];
		$(table).find("thead tr").first().find("th").each(function () {
			header.push($(this).text().replace(/\s+/g, " ").trim());
		});
		var body = [];
		var nodes = $(table).dataTable().fnGetNodes();
		$(nodes).each(function () {
			var cells = [];
			$(this).find("td").each(function () {
				cells.push($(this).text().replace(/\s+/g, " ").trim());
			});
			body.push(cells);
		});
		return {header: header, body: body};
	}

	function asCsv(rows) {
		function cell(value) {
			value = value == null ? "" : String(value);
			return '"' + value.replace(/"/g, '""') + '"';
		}
		var lines = [rows.header.map(cell).join(",")];
		rows.body.forEach(function (row) {
			lines.push(row.map(cell).join(","));
		});
		return lines.join("\r\n");
	}

	function download(filename, mime, content) {
		var blob = new Blob([content], {type: mime});
		var link = document.createElement("a");
		link.href = URL.createObjectURL(blob);
		link.download = filename;
		document.body.appendChild(link);
		link.click();
		document.body.removeChild(link);
		URL.revokeObjectURL(link.href);
	}

	$(document).on("click", "a.DTTT_button_copy, a.DTTT_button_csv, a.DTTT_button_xls, a.DTTT_button_pdf", function (event) {
		event.preventDefault();
		var table = tableElement(this);
		if (!table) {
			return;
		}
		var rows = rowsOf(table);
		var button = this;
		if ($(button).hasClass("DTTT_button_copy")) {
			var text = asCsv(rows);
			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(text);
			}
			return;
		}
		if ($(button).hasClass("DTTT_button_csv")) {
			download("listado.csv", "text/csv;charset=utf-8", "\uFEFF" + asCsv(rows));
			return;
		}
		if ($(button).hasClass("DTTT_button_xls")) {
			var html = "<table><tr>" + rows.header.map(function (cell) {
				return "<th>" + $("<div>").text(cell).html() + "</th>";
			}).join("") + "</tr>";
			rows.body.forEach(function (row) {
				html += "<tr>" + row.map(function (cell) {
					return "<td>" + $("<div>").text(cell).html() + "</td>";
				}).join("") + "</tr>";
			});
			html += "</table>";
			download("listado.xls", "application/vnd.ms-excel;charset=utf-8", "\uFEFF" + html);
			return;
		}
		var view = window.open("", "_blank");
		if (!view) {
			return;
		}
		var sheet = "<table border='1' cellspacing='0' cellpadding='6'><tr>" + rows.header.map(function (cell) {
			return "<th>" + $("<div>").text(cell).html() + "</th>";
		}).join("") + "</tr>";
		rows.body.forEach(function (row) {
			sheet += "<tr>" + row.map(function (cell) {
				return "<td>" + $("<div>").text(cell).html() + "</td>";
			}).join("") + "</tr>";
		});
		sheet += "</table>";
		view.document.write("<html><head><title>Listado</title></head><body>" + sheet + "</body></html>");
		view.document.close();
		view.focus();
		view.print();
	});
});
