
$(document).ready(function () {

    console.log("Bike Shop Cart JS Loaded!");

    const CART_KEY = "shops";

    // Get Cart Items
    function getCart() {
        try {
            return JSON.parse(localStorage.getItem(CART_KEY)) || [];
        } catch (error) {
            console.error("Cart data error:", error);
            return [];
        }
    }

    // Save Cart Items
    function saveCart(items) {
        localStorage.setItem(CART_KEY, JSON.stringify(items));
    }

    // Calculate Cart Count
    function count() {
        let items = getCart();

        let total = items.reduce(function (sum, item) {
            return sum + (Number(item.qty) || 0);
        }, 0);

        $("#item-count").text(total);
    }

    // Add To Cart
    $(document).on("click", ".addToCart", function (e) {

        e.preventDefault();

        let id = String($(this).attr("data-id"));
        let name = $(this).attr("data-name");
        let price = Number($(this).attr("data-price")) || 0;
        let discount = Number($(this).attr("data-discount")) || 0;
        let image = $(this).attr("data-image");

        if (!id || id === "undefined") {
            alert("Bike ID is missing!");
            return;
        }

        let items = getCart();

        let existing = items.find(item => String(item.id) === id);

        if (existing) {

            existing.qty = (Number(existing.qty) || 0) + 1;

        } else {

            items.push({
                id: id,
                name: name,
                price: price,
                discount: discount,
                image: image,
                qty: 1
            });

        }

        saveCart(items);

        count();

        alert(name + " added to your Bike Shop cart!");

        console.log("Updated Bike Cart:", items);

    });

    // Initial Cart Count
    count();

    // Update Cart Count When Storage Changes
    window.addEventListener("storage", function () {
        count();
    });

});
