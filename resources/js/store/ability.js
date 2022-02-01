export default (store) => {
	const ability = store.getters.ability

	ability.update(store.state.rules)



	return store.subscribe((mutation) => {

		if (mutation.type === 'updateAbilities')
		{	
	 		//console.log('payload', mutation.payload)
	 			ability.update([
			        {
			            "actions": ["read"],
			            "subject": ["all"]
			        },
			        {
			            "actions": ["manage"],
			            "subject": ["Article"],
			            // "conditions": {
			            //     "author_id": 2
			            // }
			        },
			        {
			            "actions": ["read", "update"],
			            "subject": ["User"],
			            // "conditions": {
			            //     "id": 2
			            // }
			        }
			    ])
	// 			//ability.update([{subject: 'all', actions: store.state.rules }])

	// 			ability.update(store.state.rules)


	 			//console.log('abilityPlu', ability)
			}
	})
}