const form = document.getElementById("productForm");

const productNameInput = document.getElementById("product_name");
const priceInput = document.getElementById("price");
const quantityInput = document.getElementById("quantity");

const productNameError = document.getElementById("productNameError");
const priceError = document.getElementById("priceError");
const quantityError = document.getElementById("quantityError");

form.addEventListener("submit", function (event) {
    let isValid = true;

    // Remove previous errors
    clearError(productNameInput, productNameError);
    clearError(priceInput, priceError);
    clearError(quantityInput, quantityError);

    const productName = productNameInput.value.trim();
    const price = Number(priceInput.value);
    const quantity = Number(quantityInput.value);

    // Validate product name
    if (productName.length === 0) {
        showError(
            productNameInput,
            productNameError,
            "Product name is required."
        );
        isValid = false;
    } else if (productName.length < 3) {
        showError(
            productNameInput,
            productNameError,
            "Product name must be at least 3 characters."
        );
        isValid = false;
    }

    // Validate price
    if (priceInput.value.trim() === "") {
        showError(
            priceInput,
            priceError,
            "Price is required."
        );
        isValid = false;
    } else if (!Number.isFinite(price) || price <= 0) {
        showError(
            priceInput,
            priceError,
            "Price must be greater than 0."
        );
        isValid = false;
    }

    // Validate quantity
    if (quantityInput.value.trim() === "") {
        showError(
            quantityInput,
            quantityError,
            "Quantity is required."
        );
        isValid = false;
    } else if (!Number.isInteger(quantity) || quantity < 1) {
        showError(
            quantityInput,
            quantityError,
            "Quantity must be a whole number of at least 1."
        );
        isValid = false;
    }

    if (!isValid) {
        event.preventDefault();
    }
});

function showError(input, errorElement, message) {
    input.classList.add("invalid");
    errorElement.textContent = message;
}

function clearError(input, errorElement) {
    input.classList.remove("invalid");
    errorElement.textContent = "";
}