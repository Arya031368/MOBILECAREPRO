function addToCart(name,price){

let cart=
JSON.parse(localStorage.getItem("cart"))
|| [];

cart.push({
name:name,
price:price,
quantity:1
});

localStorage.setItem(
"cart",
JSON.stringify(cart)
);

alert(name + " Added To Cart");

}
