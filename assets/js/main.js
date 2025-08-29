function fetchUsers(){
    fetch('api/user_api.php').then(res=>res.json()).then(data=>{
        const tbody = document.querySelector('#userTable tbody');
        tbody.innerHTML='';
        data.forEach(u=>{
            const tr = document.createElement('tr');
            tr.innerHTML=`<td class="py-2 px-4 border-b">${u.id}</td>
            <td class="py-2 px-4 border-b">${u.username}</td>
            <td class="py-2 px-4 border-b">${u.email}</td>
            <td class="py-2 px-4 border-b">${u.phone}</td>
            <td class="py-2 px-4 border-b">${u.role}</td>
            <td class="py-2 px-4 border-b">-</td>`;
            tbody.appendChild(tr);
        });
    });
}

function fetchProducts(){
    fetch('api/product_api.php').then(res=>res.json()).then(data=>{
        const tbody = document.querySelector('#productTable tbody');
        tbody.innerHTML='';
        data.forEach(p=>{
            const tr = document.createElement('tr');
            tr.innerHTML=`<td class="py-2 px-4 border-b">${p.id}</td>
            <td class="py-2 px-4 border-b">${p.name}</td>
            <td class="py-2 px-4 border-b">${p.price}</td>
            <td class="py-2 px-4 border-b">${p.stock}</td>
            <td class="py-2 px-4 border-b">${p.category}</td>
            <td class="py-2 px-4 border-b">-</td>`;
            tbody.appendChild(tr);
        });
    });
}
