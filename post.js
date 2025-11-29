

function post(){
    const input = document.getElementById("textarea");

    const text = input.value.trim();

    const postdiv = document.getElementById("postdiv");

    if(text !== ""){

        const newpost = document.createElement("p");
        newpost.className = "p-2 bg-white rounded-xl my-2";
        newpost.textContent = text;
        postdiv.appendChild(newpost);
        
        input.value = "";
    }

    
}