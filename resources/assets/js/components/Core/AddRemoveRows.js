import React, {Component} from 'react'
/**Usage
 *
 <AddRemoveRows minItems={1} items={this.state.formData.items} onItemDeleted={(items) => {this.setState({formData: Object.assign(this.state.formData, {items: items})})}}>
 {(idx) => {return <div/>}}
 </AddRemoveRows>
 */
export default class AddRemoveRows extends Component{

    constructor(props) {
        super(props);
        let items = [];
        if(this.props.items.length === 0){
            if(this.props.minItems > 0){
                for(let i=0;i<this.props.minItems;i++){
                    items.push({});
                }
            }
        }else{
            items = this.props.items;
        }

        this.state = {
            items: items
        }
    }

    handleAddItem() {
        this.setState({items: this.state.items.concat([{}])})
    }

    handleRemoveItem(idx) {
        if(this.state.items.length === parseInt(this.props.minItems)){
            return false;
        }
        this.setState({items: this.state.items.filter((s, sidx) => idx !== sidx)})
        this.props.onItemDeleted(this.props.items.filter((s, sidx) => idx !== sidx))
    }

    enrichChild(child, idx) {
        if(child.type === "input" || child.type === "select"){
            let name = child.props.name.replace("0", idx);
            return {
                name: name,
                value: this.props.valueFunc(name),
                onChange: (e) => {
                    this.props.onChange(e);
                    if(e.target.value === ""){
                        if(this.isEmptyObject(this.props.items[idx])){
                            this.handleRemoveItem(idx);
                        }
                    }
                }
            };
        }

    }

    isEmptyObject(o) {
        return Object.keys(o).every(function(x) {
            return o[x]===''||o[x]===null;  // or just "return o[x];" for falsy values
        });
    }

    render() {

        return (
            <div>
                {this.state.items.map((item, idx) => {
                    return (
                        <div key={idx}>
                            {this.props.children(idx)}
                            {idx >= parseInt(this.props.minItems) && !this.props.removeButton && <button type="button" onClick={this.handleRemoveItem.bind(this, idx)} className="small">Remove Item</button>
                            }
                            {idx >= parseInt(this.props.minItems) && this.props.removeButton && React.cloneElement(
                                this.props.removeButton,
                                {onClick: this.handleRemoveItem.bind(this, idx)}
                            )
                            }

                        </div>
                    )
                })}
                {parseInt(this.props.maxItems) > this.state.items.length && this.props.addButton && React.cloneElement(
                    this.props.addButton,
                    {onClick: this.handleAddItem.bind(this)}
                    )
                }
                {parseInt(this.props.maxItems) > this.state.items.length && !this.props.addButton && <button type="button" onClick={this.handleAddItem.bind(this)} className="small">Add Item</button>}
            </div>
        )

    }


    recursiveMap(children, fn, idx) {
        return React.Children.map(children, child => {
                if (!React.isValidElement(child)) {
                    return child;
                }

                if (child.props.children) {
                    let children = this.recursiveMap(child.props.children, fn, idx);
                    child = React.cloneElement(child, {
                        children: React.Children.count(child.props.children) === 1 ? children[0] : children
                    });
                }

                return React.cloneElement(child, fn(child, idx));
            }
        )
    };
}

AddRemoveRows.defaultProps = {
    minItems: 0,
    maxItems: 1000,
    items: []
};