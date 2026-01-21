import { useState, useEffect } from 'react'
import Input from '../common/Input'
import Select from '../common/Select'
import Table from '../common/Table'
import api from '../../services/api'
import './SalesList.css'

function SalesList({ sales, loading, filters, onFiltersChange, columns, actions }) {
  const [pumps, setPumps] = useState([])
  const [clients, setClients] = useState([])

  useEffect(() => {
    loadFiltersData()
  }, [])

  const loadFiltersData = async () => {
    try {
      const [pumpsRes, clientsRes] = await Promise.all([
        api.get('/pumps'),
        api.get('/customers')
      ])
      setPumps(pumpsRes.data.data || [])
      setClients(clientsRes.data.data || [])
    } catch (error) {
      console.error('Erro ao carregar dados dos filtros:', error)
    }
  }

  const pumpOptions = [
    { value: '', label: 'Todas as Bombas' },
    ...pumps.map(pump => ({
      value: pump.id,
      label: `Bomba #${pump.number}`
    }))
  ]

  const clientOptions = [
    { value: '', label: 'Todos os Clientes' },
    ...clients.map(client => ({
      value: client.id,
      label: client.name
    }))
  ]

  return (
    <div className="sales-list">
      <div className="sales-filters">
        <Input
          label="Data Inicial"
          type="date"
          value={filters.start_date}
          onChange={(e) => onFiltersChange(prev => ({ ...prev, start_date: e.target.value }))}
        />
        <Input
          label="Data Final"
          type="date"
          value={filters.end_date}
          onChange={(e) => onFiltersChange(prev => ({ ...prev, end_date: e.target.value }))}
        />
        <Select
          label="Bomba"
          value={filters.pump_id}
          onChange={(e) => onFiltersChange(prev => ({ ...prev, pump_id: e.target.value }))}
          options={pumpOptions}
        />
        <Select
          label="Cliente"
          value={filters.client_id}
          onChange={(e) => onFiltersChange(prev => ({ ...prev, client_id: e.target.value }))}
          options={clientOptions}
        />
      </div>

      {loading ? (
        <div className="loading">Carregando...</div>
      ) : (
        <Table
          columns={columns}
          data={sales}
          actions={actions}
          emptyMessage="Nenhuma venda encontrada"
        />
      )}
    </div>
  )
}

export default SalesList

