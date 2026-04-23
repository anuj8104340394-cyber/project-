function savetodb(data) {
    return new Promise((resolve, reject) => {
        let internetspeed = Math.floor(Math.random() * 100) + 1;

        if (internetspeed > 40) {
            resolve("Data saved successfully");
        } else {
            reject("Failed to save data");
        }
    });
}

let req = savetodb("some data");

req.then((result) => {
    console.log(result);
}).catch((error) => {
    console.error(error);
});