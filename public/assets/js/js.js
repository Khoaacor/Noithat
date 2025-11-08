document.addEventListener("DOMContentLoaded", function () {
    const hiddenSection = document.querySelector(".hidden");
    const imageContainers = document.querySelectorAll(".image-container");

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Khi phần .hidden xuất hiện trong viewport, cho hiển thị phần đó
                hiddenSection.classList.add("show");

                // Sau 1 giây, từng ảnh trượt từ trái sang phải
                setTimeout(() => {
                    imageContainers.forEach((container, index) => {
                        setTimeout(() => {
                            container.style.opacity = "1";
                            container.style.transform = "translateX(0)";
                        }, index * 500); // Delay 0.5s cho từng ảnh
                    });
                }, 1000); // Đợi chữ hiện xong mới load ảnh

                observer.unobserve(entry.target); // Chỉ chạy một lần
            }
        });
    }, { threshold: 1 }); // Khi bất kỳ phần nào của .hidden vào viewport
});
  document.addEventListener("DOMContentLoaded", function() {
    // Lấy tất cả các li trong ul
    const listItems = document.querySelectorAll('.most ul li');
    
    listItems.forEach(item => {
        item.addEventListener('click', function() {
            // Ẩn tất cả các div
            const divs = document.querySelectorAll('[id^="hot-products"], [id^="new-arrivals"], [id^="best-sellers"], [id^="sale-items"]');
            divs.forEach(div => div.style.display = 'none');
            
            // Lấy id của div tương ứng với text của li
            const divId = item.textContent.toLowerCase().replace(/\s+/g, '-');
            
            // Hiển thị div tương ứng
            document.getElementById(divId).style.display = 'flex';
            
            // Loại bỏ class 'active' khỏi tất cả li
            listItems.forEach(li => li.classList.remove('active'));
            
            // Thêm class 'active' vào li hiện tại
            item.classList.add('active');
        });
    });
});
document.addEventListener("DOMContentLoaded", function () {
    const hiddenSection = document.querySelector(".hidden");
    const imageContainers = document.querySelectorAll(".image-container");

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Hiện phần .hidden (cả chữ & ảnh bên trái)
                hiddenSection.classList.add("show");

                // Sau 1 giây, từng ảnh trượt từ trái sang phải
                setTimeout(() => {
                    imageContainers.forEach((container, index) => {
                        setTimeout(() => {
                            container.style.opacity = "1";
                            container.style.transform = "translateX(0)";
                        }, index * 500); // Delay 0.5s cho từng ảnh
                    });
                }, 1000); // Đợi chữ hiện xong mới load ảnh

                observer.unobserve(entry.target); // Chỉ chạy một lần
            }
        });
    }, { threshold: 0.3 });

    observer.observe(hiddenSection);

});

document.getElementById("login").addEventListener("click", function () {
    // Active li
    document.getElementById("login").classList.add("active2");
    document.getElementById("register").classList.remove("active2");

    // Hiển thị nội dung tương ứng
    document.getElementById("login-box").classList.add("show");
    document.getElementById("register-box").classList.remove("show");
});

document.getElementById("register").addEventListener("click", function () {
    // Active li
    document.getElementById("register").classList.add("active2");
    document.getElementById("login").classList.remove("active2");

    // Hiển thị nội dung tương ứng
    document.getElementById("register-box").classList.add("show");
    document.getElementById("login-box").classList.remove("show");
});