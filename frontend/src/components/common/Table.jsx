import './Table.css'

function Table({ columns, data, actions, emptyMessage = 'Nenhum registro encontrado' }) {
  // Garantir que data seja sempre um array
  const dataArray = Array.isArray(data) ? data : []
  
  // Função para obter valor de propriedade aninhada (ex: 'fuel.name')
  const getNestedValue = (obj, path) => {
    return path.split('.').reduce((current, prop) => {
      return current && current[prop] !== undefined ? current[prop] : null
    }, obj)
  }
  
  if (!dataArray || dataArray.length === 0) {
    return (
      <div className="table-empty">
        <p>{emptyMessage}</p>
      </div>
    )
  }

  return (
    <div className="table-container">
      <table className="table">
        <thead>
          <tr>
            {columns.map((col) => (
              <th key={col.key}>{col.label}</th>
            ))}
            {actions && <th>Ações</th>}
          </tr>
        </thead>
        <tbody>
          {dataArray.map((row, index) => (
            <tr key={row.id || index}>
              {columns.map((col) => {
                const value = getNestedValue(row, col.key)
                return (
                  <td key={col.key}>
                    {col.render ? col.render(value, row) : value || '-'}
                  </td>
                )
              })}
              {actions && (
                <td>
                  <div className="table-actions">
                    {actions(row)}
                  </div>
                </td>
              )}
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  )
}

export default Table

