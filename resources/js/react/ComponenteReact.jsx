import { useState } from 'react'

export default function ComponenteReact() {
    const [contador, setContador] = useState(0)

    return (
        <div className="p-4 bg-green-100 rounded-lg mt-4">
            <h3 className="text-lg font-bold text-green-700">⚛️ Componente React</h3>
            <p className="mt-2">Funcionando desde USB</p>
            <p>Contador: {contador}</p>
            <button
                onClick={() => setContador(contador + 1)}
                className="mt-2 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700"
            >
                Incrementar
            </button>
        </div>
    )
}
