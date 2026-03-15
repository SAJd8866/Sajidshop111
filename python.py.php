const { Telegraf, Markup } = require("telegraf")

const bot = new Telegraf("8609203852:AAEARTY32DTt7tL1-Dn7ZxH9F37KGpKBfpA")

const ADMIN_ID = 6759880165
const STORE_NAME = "Sajid Gaming Store"

let QR_IMAGE = "https://files.catbox.moe/r6vdvo.jpg"

let orders = {}

let PRODUCTS = {

hg_10:330,
hg_20:550,
hg_30:1000,

prime_5:170,
prime_10:330,
prime_20:600,
prime_30:900,

matrix_10:300,
matrix_20:550,
matrix_30:1000

}

bot.start((ctx)=>{

ctx.reply(`🏪 ${STORE_NAME}

Welcome ${ctx.from.first_name}`,{

reply_markup:{
keyboard:[
['🛍 Shop Now','📦 My Orders'],
['👤 Profile']
],
resize_keyboard:true

}

})

})

bot.hears("🛍 Shop Now",(ctx)=>{

ctx.reply("🎮 Select Product",{

reply_markup:{
inline_keyboard:[

[{text:"HG Cheat",callback_data:"hg"}],
[{text:"Prime Hook",callback_data:"prime"}],
[{text:"Matrix Root",callback_data:"matrix"}]

]

}

})

})

bot.action("hg",(ctx)=>{

ctx.editMessageText("HG CHEAT",{

reply_markup:{
inline_keyboard:[

[{text:`10 Day ₹${PRODUCTS.hg_10}`,callback_data:"buy_hg_10"}],
[{text:`20 Day ₹${PRODUCTS.hg_20}`,callback_data:"buy_hg_20"}],
[{text:`30 Day ₹${PRODUCTS.hg_30}`,callback_data:"buy_hg_30"}]

]

}

})

})

bot.action("prime",(ctx)=>{

ctx.editMessageText("PRIME HOOK",{

reply_markup:{
inline_keyboard:[

[{text:`5 Day ₹${PRODUCTS.prime_5}`,callback_data:"buy_prime_5"}],
[{text:`10 Day ₹${PRODUCTS.prime_10}`,callback_data:"buy_prime_10"}],
[{text:`20 Day ₹${PRODUCTS.prime_20}`,callback_data:"buy_prime_20"}],
[{text:`30 Day ₹${PRODUCTS.prime_30}`,callback_data:"buy_prime_30"}]

]

}

})

})

bot.action("matrix",(ctx)=>{

ctx.editMessageText("MATRIX ROOT",{

reply_markup:{
inline_keyboard:[

[{text:`10 Day ₹${PRODUCTS.matrix_10}`,callback_data:"buy_matrix_10"}],
[{text:`20 Day ₹${PRODUCTS.matrix_20}`,callback_data:"buy_matrix_20"}],
[{text:`30 Day ₹${PRODUCTS.matrix_30}`,callback_data:"buy_matrix_30"}]

]

}

})

})

bot.action(/buy_(.+)/,(ctx)=>{

let product = ctx.match[1]
let amount = PRODUCTS[product]

let ref = Math.random().toString(36).substring(2,9)

orders[ref] = {

user:ctx.from.id,
product,
amount,
status:"pending"

}

ctx.replyWithPhoto(QR_IMAGE,{

caption:`🧾 ORDER ID: ${ref}

💰 Amount: ₹${amount}

Scan QR and pay.

Send screenshot after payment.`

})

})

bot.on("photo",(ctx)=>{

let user = ctx.from.id

let orderId = Object.keys(orders).find(
o=>orders[o].user===user && orders[o].status==="pending"
)

if(!orderId) return ctx.reply("No pending order")

orders[orderId].status="waiting"

let file = ctx.message.photo.pop().file_id

bot.telegram.sendPhoto(ADMIN_ID,file,{

caption:`💳 Payment Screenshot

User: ${user}

Order: ${orderId}

Product: ${orders[orderId].product}

Amount: ₹${orders[orderId].amount}

Send key:
/givekey ${orderId} KEY`

})

ctx.reply("Payment sent for verification")

})

bot.command("givekey",(ctx)=>{

if(ctx.from.id!==ADMIN_ID) return

let args = ctx.message.text.split(" ")

let order = args[1]
let key = args[2]

if(!orders[order]) return ctx.reply("Order not found")

bot.telegram.sendMessage(orders[order].user,

`✅ Payment Confirmed

🔑 Your Key:

${key}

Enjoy ❤️`

)

orders[order].status="paid"

ctx.reply("Key sent")

})

bot.hears("📦 My Orders",(ctx)=>{

let user = ctx.from.id

let text = "📦 Your Orders\n\n"

for(let id in orders){

if(orders[id].user===user){

text+=`ID: ${id}
${orders[id].product}
${orders[id].status}

`

}

}

ctx.reply(text)

})

bot.hears("👤 Profile",(ctx)=>{

ctx.reply(`👤 User ID: ${ctx.from.id}`)

})

bot.launch()

console.log("🚀 Ultra Pro Shop Bot Running")

