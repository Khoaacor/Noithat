<script>
fetch("AdminController.php") // Gọi API lấy dữ liệu
    .then(response => response.json())
    .then(data => {
        // Xử lý dữ liệu lấy từ PHP
        const labels = data.map(item => item.date);
        const doanhThuBanHang = data.map(item => item.sales_revenue);
        const doanhThuDichVu = data.map(item => item.service_revenue);
        const tongDoanhThu = doanhThuBanHang.map((value, index) => value + doanhThuDichVu[index]);

        var ctx = document.getElementById("areaChart").getContext("2d");
        var areaChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: "Doanh Thu Bán Hàng",
                        data: doanhThuBanHang,
                        borderColor: "rgba(255, 99, 132, 1)",
                        backgroundColor: "rgba(255, 99, 132, 0.2)",
                        borderWidth: 2,
                        fill: true,
                        tension: 0.5
                    },
                    {
                        label: "Doanh Thu Dịch Vụ",
                        data: doanhThuDichVu,
                        borderColor: "rgba(54, 162, 235, 1)",
                        backgroundColor: "rgba(54, 162, 235, 0.2)",
                        borderWidth: 2,
                        fill: true,
                        tension: 0.5
                    },
                    {
                        label: "Tổng Doanh Thu",
                        data: tongDoanhThu,
                        borderColor: "rgba(75, 192, 192, 1)",
                        backgroundColor: "rgba(75, 192, 192, 0.2)",
                        borderWidth: 2,
                        fill: true,
                        tension: 0.5
                    }
                ]
            },
            options: {
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    })
    .catch(error => console.error("Lỗi tải dữ liệu:", error));
</script>
