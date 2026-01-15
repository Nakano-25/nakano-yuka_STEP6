//設問5-1, 設問5-2, 設問5-3, 設問5-4, 設問5-5
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("contactForm");
    if (form) {
        form.addEventListener("submit", (e) => {
            const nameEl = document.getElementById("name");
            const companyEl = document.getElementById("companyName");
            const emailEl = document.getElementById("email");
            const ageEl = document.getElementById("age");
            const messageEl = document.getElementById("message");

            const name = nameEl.value.trim();
            const companyName = companyEl.value.trim();
            const email = emailEl.value.trim();
            const age = ageEl.value.trim();
            const message = messageEl.value.trim();

            if (!name || !companyName || !email || !age || !message) {
                e.preventDefault();
                alert("必須項目が未入力です。入力内容をご確認ください。");
                return;
            }

            const confirmMessage =
                "下記の内容を本当に送信しますか？\n\n" +
                "お名前 ➡ " + name + "\n" +
                "会社名 ➡ " + companyName + "\n" +
                "メールアドレス ➡ " + email + "\n" +
                "年齢 ➡ " + age + "\n" +
                "お問い合わせ内容 ➡ " + message;

            if (!confirm(confirmMessage)) {
                e.preventDefault();
            }
        });
    }

//querySelectorを用いた要素取得に変更
    const changeBtn = document.querySelector("#changeBtn");
    const footer = document.querySelector("footer");

    if (changeBtn && footer) {
        const colors = ["blue", "red", "yellow", "gray"];
        let currentIndex = 0;

        changeBtn.addEventListener("click", () => {
            footer.style.backgroundColor = colors[currentIndex];
            currentIndex = (currentIndex + 1) % colors.length;
        });
    }
});