import { useState, useEffect } from 'react'
import Layout from '../common/Layout'
import Button from '../common/Button'
import Table from '../common/Table'
import Input from '../common/Input'
import Select from '../common/Select'
import api from '../../services/api'
import { formatCurrency, formatDateTime } from '../../utils/validation'
import './Reports.css'

function Reports() {
  const [reports, setReports] = useState([])
  const [reportSummary, setReportSummary] = useState(null)
  const [stockMovements, setStockMovements] = useState([])
  const [loading, setLoading] = useState(false)
  const [filters, setFilters] = useState({
    report_type: 'sales',
    start_date: '',
    end_date: '',
    fuel_id: '',
    pump_id: ''
  })
  const [fuels, setFuels] = useState([])
  const [pumps, setPumps] = useState([])

  useEffect(() => {
    loadFiltersData()
  }, [])

  const loadFiltersData = async () => {
    try {
      const [fuelsRes, pumpsRes] = await Promise.all([
        api.get('/fuels'),
        api.get('/pumps')
      ])
      setFuels(fuelsRes.data.data || [])
      setPumps(pumpsRes.data.data || [])
    } catch (error) {
      console.error('Erro ao carregar dados dos filtros:', error)
    }
  }

  const handleGenerateReport = async () => {
    try {
      setLoading(true)
      const params = new URLSearchParams()
      params.append('report_type', filters.report_type)
      
      // Converter os nomes dos parâmetros para o formato esperado pelo backend
      if (filters.start_date) params.append('date_from', filters.start_date)
      if (filters.end_date) params.append('date_to', filters.end_date)
      if (filters.fuel_id) params.append('fuel_id', filters.fuel_id)
      if (filters.pump_id) params.append('pump_id', filters.pump_id)
      
      const response = await api.get(`/reports?${params}`)
      
      // Extrair os dados baseado no tipo de relatório
      const reportData = response.data.data
      let dataArray = []
      let summary = null
      
      if (filters.report_type === 'sales') {
        // Para vendas, o backend retorna {sales: [...], total_sales, total_quantity, total_amount}
        dataArray = Array.isArray(reportData?.sales) ? reportData.sales : []
        summary = {
          total_sales: reportData?.total_sales || 0,
          total_quantity: reportData?.total_quantity || 0,
          total_amount: reportData?.total_amount || 0
        }
      } else if (filters.report_type === 'stock') {
        // Para estoque, o backend retorna {stocks: [...], low_stock_alerts: [], movements: [...]}
        dataArray = Array.isArray(reportData?.stocks) ? reportData.stocks : []
        setStockMovements(Array.isArray(reportData?.movements) ? reportData.movements : [])
      } else if (filters.report_type === 'financial') {
        // Para financeiro, pode retornar {movements: [...]} ou array direto
        dataArray = Array.isArray(reportData?.movements) ? reportData.movements : (Array.isArray(reportData) ? reportData : [])
      } else if (Array.isArray(reportData)) {
        // Para outros tipos, pode ser um array direto
        dataArray = reportData
      } else if (reportData && typeof reportData === 'object') {
        // Se for um objeto, tentar encontrar um array dentro
        dataArray = Object.values(reportData).find(val => Array.isArray(val)) || []
      }
      
      setReports(dataArray)
      setReportSummary(summary)
      
      // Limpar movimentações se não for relatório de estoque
      if (filters.report_type !== 'stock') {
        setStockMovements([])
      }
    } catch (error) {
      console.error('Erro ao gerar relatório:', error)
      setReports([]) // Garantir que seja um array mesmo em caso de erro
    } finally {
      setLoading(false)
    }
  }

  const handleDownloadPDF = async () => {
    try {
      if (reports.length === 0) {
        alert('Gere o relatório primeiro antes de baixar o PDF')
        return
      }

      // Criar conteúdo HTML para o PDF
      const columns = getColumns()
      let html = `
        <!DOCTYPE html>
        <html>
        <head>
          <meta charset="UTF-8">
          <title>Relatório de ${filters.report_type === 'sales' ? 'Vendas' : filters.report_type}</title>
          <style>
            @media print {
              @page { margin: 1cm; }
            }
            body { font-family: Arial, sans-serif; padding: 20px; }
            h1 { text-align: center; margin-bottom: 20px; }
            .filters { margin-bottom: 20px; font-size: 12px; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 11px; }
            th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
            th { background-color: #f2f2f2; font-weight: bold; }
            .summary { margin-bottom: 20px; padding: 10px; background-color: #f9f9f9; }
            .summary h3 { margin-top: 0; }
            .summary-item { margin: 5px 0; }
          </style>
        </head>
        <body>
          <h1>Relatório de ${filters.report_type === 'sales' ? 'Vendas' : filters.report_type}</h1>
          <div class="filters">
            ${filters.start_date ? `<p>Data Inicial: ${filters.start_date}</p>` : ''}
            ${filters.end_date ? `<p>Data Final: ${filters.end_date}</p>` : ''}
          </div>
      `

      if (reportSummary && filters.report_type === 'sales') {
        html += `
          <div class="summary">
            <h3>Resumo</h3>
            <div class="summary-item"><strong>Total de Vendas:</strong> ${reportSummary.total_sales}</div>
            <div class="summary-item"><strong>Quantidade Total:</strong> ${parseFloat(reportSummary.total_quantity).toFixed(2)} L</div>
            <div class="summary-item"><strong>Valor Total:</strong> ${formatCurrency(reportSummary.total_amount)}</div>
          </div>
        `
      }

      html += '<table><thead><tr>'
      columns.forEach(col => {
        html += `<th>${col.label}</th>`
      })
      html += '</tr></thead><tbody>'

      reports.forEach(row => {
        html += '<tr>'
        columns.forEach(col => {
          const value = col.key.includes('.') 
            ? col.key.split('.').reduce((obj, key) => obj?.[key], row)
            : row[col.key]
          const displayValue = col.render ? col.render(value, row) : (value || '-')
          html += `<td>${String(displayValue).replace(/</g, '&lt;').replace(/>/g, '&gt;')}</td>`
        })
        html += '</tr>'
      })

      html += '</tbody></table>'

      // Adicionar tabela de movimentações se for relatório de estoque
      if (filters.report_type === 'stock' && stockMovements.length > 0) {
        html += `
          <h2 style="margin-top: 30px; margin-bottom: 15px;">Movimentações de Estoque</h2>
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Data/Hora</th>
                <th>Combustível</th>
                <th>Tipo</th>
                <th>Quantidade</th>
                <th>Referência</th>
              </tr>
            </thead>
            <tbody>
        `

        stockMovements.forEach(movement => {
          const fuel = movement.fuel || {}
          const unit = fuel.unit || 'liters'
          const unitLabels = {
            liters: 'L',
            gallons: 'Gal',
            kilograms: 'Kg',
            meters: 'm³'
          }
          
          const quantity = `${parseFloat(movement.quantity || 0).toFixed(2)} ${unitLabels[unit] || unit}`
          const type = movement.type === 'entry' ? 'Entrada' : 'Saída'
          
          let reference = '-'
          if (movement.reference_type) {
            const types = {
              'App\\Models\\Purchase': 'Compra',
              'App\\Models\\Sale': 'Venda',
              'App\\Models\\Stock': 'Ajuste Manual'
            }
            reference = types[movement.reference_type] || movement.reference_type.split('\\').pop()
          }

          html += `
            <tr>
              <td>${movement.id || '-'}</td>
              <td>${formatDateTime(movement.created_at)}</td>
              <td>${fuel.name || '-'}</td>
              <td>${type}</td>
              <td>${quantity}</td>
              <td>${reference}</td>
            </tr>
          `
        })

        html += `
            </tbody>
          </table>
        `
      }

      html += '</body></html>'

      // Abrir nova janela e imprimir
      const printWindow = window.open('', '_blank')
      printWindow.document.write(html)
      printWindow.document.close()
      setTimeout(() => {
        printWindow.print()
      }, 250)
    } catch (error) {
      console.error('Erro ao gerar PDF:', error)
      alert('Erro ao gerar PDF. Tente novamente.')
    }
  }

  const handleDownloadExcel = async () => {
    try {
      if (reports.length === 0) {
        alert('Gere o relatório primeiro antes de baixar o Excel')
        return
      }

      const columns = getColumns()
      
      // Criar CSV
      let csv = ''
      
      // Cabeçalho da tabela principal
      csv += columns.map(col => `"${col.label}"`).join(',') + '\n'
      
      // Dados da tabela principal
      reports.forEach(row => {
        const values = columns.map(col => {
          const value = col.key.includes('.') 
            ? col.key.split('.').reduce((obj, key) => obj?.[key], row)
            : row[col.key]
          const displayValue = col.render ? col.render(value, row) : (value || '')
          // Escapar aspas e quebras de linha
          return `"${String(displayValue).replace(/"/g, '""')}"`
        })
        csv += values.join(',') + '\n'
      })

      // Adicionar movimentações se for relatório de estoque
      if (filters.report_type === 'stock' && stockMovements.length > 0) {
        csv += '\n\n'
        csv += '"Movimentações de Estoque"\n'
        csv += '"ID","Data/Hora","Combustível","Tipo","Quantidade","Referência"\n'
        
        stockMovements.forEach(movement => {
          const fuel = movement.fuel || {}
          const unit = fuel.unit || 'liters'
          const unitLabels = {
            liters: 'L',
            gallons: 'Gal',
            kilograms: 'Kg',
            meters: 'm³'
          }
          
          const quantity = `${parseFloat(movement.quantity || 0).toFixed(2)} ${unitLabels[unit] || unit}`
          const type = movement.type === 'entry' ? 'Entrada' : 'Saída'
          
          let reference = '-'
          if (movement.reference_type) {
            const types = {
              'App\\Models\\Purchase': 'Compra',
              'App\\Models\\Sale': 'Venda',
              'App\\Models\\Stock': 'Ajuste Manual'
            }
            reference = types[movement.reference_type] || movement.reference_type.split('\\').pop()
          }

          csv += `"${movement.id || '-'}","${formatDateTime(movement.created_at)}","${fuel.name || '-'}","${type}","${quantity}","${reference}"\n`
        })
      }

      // Adicionar BOM para Excel reconhecer UTF-8
      const BOM = '\uFEFF'
      const blob = new Blob([BOM + csv], { type: 'text/csv;charset=utf-8;' })
      const url = window.URL.createObjectURL(blob)
      const link = document.createElement('a')
      link.href = url
      link.setAttribute('download', `relatorio-${filters.report_type}-${Date.now()}.csv`)
      document.body.appendChild(link)
      link.click()
      link.remove()
      window.URL.revokeObjectURL(url)
    } catch (error) {
      console.error('Erro ao baixar Excel:', error)
      alert('Erro ao gerar Excel. Tente novamente.')
    }
  }

  const getColumns = () => {
    switch (filters.report_type) {
      case 'sales':
        return [
          { key: 'id', label: 'ID' },
          { key: 'sale_number', label: 'Número da Venda' },
          { key: 'created_at', label: 'Data/Hora', render: (value) => formatDateTime(value) },
          { key: 'fuel.name', label: 'Combustível' },
          { key: 'pump.code', label: 'Bomba' },
          { key: 'quantity_liters', label: 'Quantidade (L)', render: (value) => `${parseFloat(value || 0).toFixed(2)} L` },
          { key: 'price_per_liter', label: 'Preço/L', render: (value) => formatCurrency(value || 0) },
          { key: 'total_amount', label: 'Total', render: (value) => formatCurrency(value || 0) },
          { 
            key: 'payment_method', 
            label: 'Pagamento', 
            render: (value) => {
              const methods = {
                cash: 'Dinheiro',
                credit_card: 'Cartão de Crédito',
                debit_card: 'Cartão de Débito',
                pix: 'PIX',
                credit: 'Crédito'
              }
              return methods[value] || value
            }
          },
          {
            key: 'status',
            label: 'Status',
            render: (value) => {
              const status = {
                completed: 'Concluída',
                cancelled: 'Cancelada',
                pending: 'Pendente'
              }
              return status[value] || value
            }
          }
        ]
      case 'financial':
        return [
          { key: 'id', label: 'ID' },
          { key: 'created_at', label: 'Data', render: (value) => formatDateTime(value) },
          { key: 'description', label: 'Descrição' },
          { key: 'type', label: 'Tipo', render: (value) => value === 'income' ? 'Entrada' : 'Saída' },
          { key: 'amount', label: 'Valor', render: (value) => formatCurrency(value || 0) }
        ]
      case 'stock':
        return [
          { key: 'id', label: 'ID' },
          { key: 'fuel.name', label: 'Combustível' },
          { key: 'fuel.code', label: 'Código' },
          { key: 'fuel.unit', label: 'Unidade' },
          { 
            key: 'current_quantity', 
            label: 'Quantidade Atual', 
            render: (value, row) => {
              const unit = row.fuel?.unit || 'liters'
              const unitLabels = {
                liters: 'L',
                gallons: 'Gal',
                kilograms: 'Kg',
                meters: 'm³'
              }
              return `${parseFloat(value || 0).toFixed(2)} ${unitLabels[unit] || unit}`
            }
          },
          { 
            key: 'minimum_level', 
            label: 'Nível Mínimo', 
            render: (value, row) => {
              const unit = row.fuel?.unit || 'liters'
              const unitLabels = {
                liters: 'L',
                gallons: 'Gal',
                kilograms: 'Kg',
                meters: 'm³'
              }
              return `${parseFloat(value || 0).toFixed(2)} ${unitLabels[unit] || unit}`
            }
          },
          {
            key: 'fuel.min_stock_level',
            label: 'Nível Mínimo Configurado',
            render: (value, row) => {
              const unit = row.fuel?.unit || 'liters'
              const unitLabels = {
                liters: 'L',
                gallons: 'Gal',
                kilograms: 'Kg',
                meters: 'm³'
              }
              return `${parseFloat(value || 0).toFixed(2)} ${unitLabels[unit] || unit}`
            }
          },
          {
            key: 'status',
            label: 'Status',
            render: (value, row) => {
              const current = parseFloat(row.current_quantity || 0)
              const minimum = parseFloat(row.minimum_level || 0)
              const configured = parseFloat(row.fuel?.min_stock_level || 0)
              const minLevel = minimum > 0 ? minimum : configured
              
              if (current <= minLevel * 0.5) {
                return 'Crítico'
              } else if (current <= minLevel) {
                return 'Atenção'
              }
              return 'Normal'
            }
          },
          { key: 'updated_at', label: 'Última Atualização', render: (value) => formatDateTime(value) }
        ]
      default:
        return []
    }
  }

  const reportTypeOptions = [
    { value: 'sales', label: 'Vendas' },
    { value: 'financial', label: 'Financeiro' },
    { value: 'stock', label: 'Estoque' },
    { value: 'clients', label: 'Clientes' }
  ]

  const fuelOptions = [
    { value: '', label: 'Todos os Combustíveis' },
    ...fuels.map(fuel => ({
      value: fuel.id,
      label: fuel.name
    }))
  ]

  const pumpOptions = [
    { value: '', label: 'Todas as Bombas' },
    ...pumps.map(pump => ({
      value: pump.id,
      label: `Bomba ${pump.code || pump.id}`
    }))
  ]

  return (
    <Layout>
      <div className="reports-page">
        <div className="page-header">
          <h1>Relatórios</h1>
          <div className="header-actions">
            <Button variant="success" onClick={handleDownloadPDF}>
              Download PDF
            </Button>
            <Button variant="primary" onClick={handleDownloadExcel}>
              Download Excel
            </Button>
          </div>
        </div>

        <div className="reports-filters">
          <Select
            label="Tipo de Relatório"
            name="report_type"
            value={filters.report_type}
            onChange={(e) => setFilters(prev => ({ ...prev, report_type: e.target.value }))}
            options={reportTypeOptions}
          />

          <Input
            label="Data Inicial"
            type="date"
            value={filters.start_date}
            onChange={(e) => setFilters(prev => ({ ...prev, start_date: e.target.value }))}
          />

          <Input
            label="Data Final"
            type="date"
            value={filters.end_date}
            onChange={(e) => setFilters(prev => ({ ...prev, end_date: e.target.value }))}
          />

          {filters.report_type === 'sales' && (
            <>
              <Select
                label="Combustível"
                name="fuel_id"
                value={filters.fuel_id}
                onChange={(e) => setFilters(prev => ({ ...prev, fuel_id: e.target.value }))}
                options={fuelOptions}
              />

              <Select
                label="Bomba"
                name="pump_id"
                value={filters.pump_id}
                onChange={(e) => setFilters(prev => ({ ...prev, pump_id: e.target.value }))}
                options={pumpOptions}
              />
            </>
          )}

          {filters.report_type === 'stock' && (
            <Select
              label="Combustível"
              name="fuel_id"
              value={filters.fuel_id}
              onChange={(e) => setFilters(prev => ({ ...prev, fuel_id: e.target.value }))}
              options={fuelOptions}
            />
          )}

          <div className="filter-actions">
            <Button variant="primary" onClick={handleGenerateReport} disabled={loading}>
              {loading ? 'Gerando...' : 'Gerar Relatório'}
            </Button>
          </div>
        </div>

        {loading ? (
          <div className="loading">Gerando relatório...</div>
        ) : (
          <>
            {reportSummary && filters.report_type === 'sales' && (
              <div className="report-summary">
                <div className="summary-card">
                  <h4>Total de Vendas</h4>
                  <p>{reportSummary.total_sales}</p>
                </div>
                <div className="summary-card">
                  <h4>Quantidade Total</h4>
                  <p>{parseFloat(reportSummary.total_quantity).toFixed(2)} L</p>
                </div>
                <div className="summary-card">
                  <h4>Valor Total</h4>
                  <p>{formatCurrency(reportSummary.total_amount)}</p>
                </div>
              </div>
            )}
            <Table
              columns={getColumns()}
              data={reports}
              emptyMessage="Nenhum dado encontrado para os filtros selecionados"
            />

            {filters.report_type === 'stock' && stockMovements.length > 0 && (
              <div style={{ marginTop: '2rem' }}>
                <h2 style={{ marginBottom: '1rem' }}>Movimentações de Estoque</h2>
                <Table
                  columns={[
                    { key: 'id', label: 'ID' },
                    { key: 'created_at', label: 'Data/Hora', render: (value) => formatDateTime(value) },
                    { key: 'fuel.name', label: 'Combustível' },
                    {
                      key: 'type',
                      label: 'Tipo',
                      render: (value) => value === 'entry' ? 'Entrada' : 'Saída'
                    },
                    {
                      key: 'quantity',
                      label: 'Quantidade',
                      render: (value, row) => {
                        const unit = row.fuel?.unit || 'liters'
                        const unitLabels = {
                          liters: 'L',
                          gallons: 'Gal',
                          kilograms: 'Kg',
                          meters: 'm³'
                        }
                        return `${parseFloat(value || 0).toFixed(2)} ${unitLabels[unit] || unit}`
                      }
                    },
                    {
                      key: 'reference_type',
                      label: 'Referência',
                      render: (value) => {
                        if (!value) return '-'
                        const types = {
                          'App\\Models\\Purchase': 'Compra',
                          'App\\Models\\Sale': 'Venda',
                          'App\\Models\\Stock': 'Ajuste Manual'
                        }
                        return types[value] || value.split('\\').pop()
                      }
                    }
                  ]}
                  data={stockMovements}
                  emptyMessage="Nenhuma movimentação encontrada"
                />
              </div>
            )}
          </>
        )}
      </div>
    </Layout>
  )
}

export default Reports

