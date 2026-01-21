import { useSelector } from 'react-redux'

export const usePermissions = () => {
  const { user } = useSelector((state) => state.auth)

  const hasPermission = (permission) => {
    if (!user) return false

    const permissions = {
      admin: [
        'users.create',
        'users.edit',
        'users.delete',
        'users.view',
        'fuels.create',
        'fuels.edit',
        'fuels.delete',
        'pumps.create',
        'pumps.edit',
        'pumps.delete',
        'sales.cancel',
        'financial.open',
        'financial.close',
        'reports.view',
        'audit.view'
      ],
      manager: [
        'users.view',
        'fuels.create',
        'fuels.edit',
        'pumps.view',
        'sales.create',
        'sales.view',
        'financial.view',
        'reports.view'
      ],
      attendant: [
        'sales.create',
        'sales.view',
        'pumps.view',
        'fuels.view'
      ],
      cashier: [
        'sales.create',
        'sales.view',
        'financial.view'
      ]
    }

    return permissions[user.role]?.includes(permission) || false
  }

  const canAccess = (resource) => {
    if (!user) return false
    if (user.role === 'admin') return true

    const accessMap = {
      users: ['admin'],
      fuels: ['admin', 'manager'],
      pumps: ['admin', 'manager', 'attendant'],
      sales: ['admin', 'manager', 'attendant', 'cashier'],
      financial: ['admin', 'manager', 'cashier'],
      clients: ['admin', 'manager', 'attendant'],
      suppliers: ['admin', 'manager'],
      reports: ['admin', 'manager'],
      'audit-logs': ['admin']
    }

    return accessMap[resource]?.includes(user.role) || false
  }

  return { hasPermission, canAccess, user }
}

export const ProtectedRoute = ({ children, permission, resource }) => {
  const { hasPermission, canAccess } = usePermissions()

  if (permission && !hasPermission(permission)) {
    return <div>Acesso negado. Você não tem permissão para acessar este recurso.</div>
  }

  if (resource && !canAccess(resource)) {
    return <div>Acesso negado. Você não tem permissão para acessar este recurso.</div>
  }

  return children
}

export default usePermissions

