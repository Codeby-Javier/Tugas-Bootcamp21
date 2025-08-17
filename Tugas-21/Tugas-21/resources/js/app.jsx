import { useEffect, useState } from 'react';
import axios from 'axios';

function App() {
  const [products, setProducts] = useState([]);

  useEffect(() => {
    axios.get('http://127.0.0.1:8000/api/data')
      .then(res => setProducts(res.data.products))
      .catch(err => console.error('Gagal fetch:', err));
  }, []);

  return (
    <div>
      <h1>Daftar Produk</h1>
      <ul>
        {products.map(p => (
          <li key={p.id}>{p.name} - Rp {p.price}</li>
        ))}
      </ul>
    </div>
  );
}

export default App;
