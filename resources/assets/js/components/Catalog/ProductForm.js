import React, {Component} from 'react'
import ReactDOM from 'react-dom';
import {Form,InputRow, ButtonRow} from '../Core/Form'
import {PanelGroup, Panel, DropdownButton, InputGroup, MenuItem,FormControl} from 'react-bootstrap'
import AddRemoveRows from '../Core/AddRemoveRows'


export default class ProductForm extends Component{


    onSubmit(response){
        console.log(response);
    }

    render(){
        let model = this.props.model || {
            product:{
                title: 'test',
                variants:[
                    {
                        color:'red'
                    }
                ]
            }
        };
        return <Form {...this.props} onSubmit={this.onSubmit.bind(this)}>
            <input type="hidden" name="_token" value={this.props.token}/>
            <div className="row">
            <div className="col-md-8">
                <Panel>
                    <InputRow type="text" name="product[title]" model={model} label="Title"/>
                    <InputRow type="text" name="product[sku]" label="SKU (Stock Keeping Unit)"/>
                    <InputRow type="textarea" name="product[description]"/>
                    <InputRow type="text" name="product[product_type]" label="Type (optional)"/>
                    <InputRow type="text" name="product[vendor]" label="Vendor (optional)"/>
                </Panel>
                <Panel>
                    <InputRow type="file" name="product[images][]" multiple/>
                </Panel>
                <Panel>
                    <div className="row">
                        <div className="col-md-6">
                        <InputRow addon="Rs." type="text" name="product[price]"/>
                        </div>
                        <div className="col-md-6">
                        <InputRow addon="Rs." type="text" name="product[compare_at_price]"/>
                        </div>
                        <div className="col-md-6">
                        <InputRow type="checkbox" name="product[taxable]" label="Is Taxable?"/>
                        </div>
                    </div>
                </Panel>
                <Panel>
                    <h3>Shipping</h3>
                    <InputRow type="checkbox" name="product[requires_shipping]" label="Requires Shipping?"/>
                    <div className="row">
                    <InputRow className="col-md-4" type="text" name="product[weight]" label="Weight" addonAfter={
                        <FormControl componentClass="select" bsClass="no-border no-background" name="product[weight_unit]" placeholder="0.00">
                            <option value="kg">kg</option>
                            <option value="g">g</option>
                            <option value="oz">oz</option>
                            <option value="lb">lb</option>
                        </FormControl>
                    }/>
                    </div>
                </Panel>
                <Panel>
                    <h3>Add Variants</h3>
                    <AddRemoveRows items={model.product.variants}>
                        {(idx) => {
                            return <div className="row">
                                <div className="col-md-3">
                                    <InputRow type="text" name={"product[variants]["+idx+"][color]"} model={model} placeholder="Color" noLabel/>
                                </div>
                                <div className="col-md-3">
                                    <InputRow type="text" name={"product[variants]["+idx+"][size]"} model={model} placeholder="Size" noLabel/>
                                </div>
                                <div className="col-md-3">
                                    <InputRow addon="Rs." type="text" name={"product[variants]["+idx+"][price]"} model={model} placeholder="Price" noLabel/>
                                </div>
                                <div className="col-md-3">
                                    <InputRow type="text" name={"product[variants]["+idx+"][sku]"} model={model} placeholder="SKU" noLabel/>
                                </div>
                            </div>
                        }}
                    </AddRemoveRows>
                </Panel>
            </div>
            <div className="col-md-4">

                <Panel>
                    <InputRow type="checkbox" name="product[categories][]" options={this.props.categories}/>
                </Panel>
            </div>
            </div>
            <ButtonRow/>
        </Form>
    }
}
